<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    /**
     * Request a Snap transaction token and redirect URL from Midtrans.
     *
     * @param  array<int, array<string, int|string>>  $itemDetails
     * @return array{token: string, redirect_url: string}
     */
    public function createSnapTransaction(Transaksi $transaksi, Order $order, User $client, array $itemDetails): array
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $transaksi->kode_transaksi,
                'gross_amount' => (int) round((float) $transaksi->total_bayar),
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $client->nama,
                'email' => $client->email,
                'phone' => $order->no_hp_penerima ?: $client->no_hp,
            ],
            'callbacks' => [
                'finish' => route('pesanan.show', $order->invoice_number),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(15)
            ->post((string) config('midtrans.snap_url'), $payload);

        if (! $response->successful()) {
            $message = $response->json('error_messages.0') ?? $response->body();
            throw new RuntimeException('Gagal membuat transaksi Midtrans: ' . $message);
        }

        $token = (string) $response->json('token');
        $redirectUrl = (string) $response->json('redirect_url');

        if ($token === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan Snap token.');
        }

        return [
            'token' => $token,
            'redirect_url' => $redirectUrl,
        ];
    }

    /**
     * Query the latest transaction status directly from Midtrans API.
     *
     * @return array<string, mixed>
     */
    public function fetchTransactionStatus(string $kodeTransaksi): array
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $url = rtrim((string) config('midtrans.status_base_url'), '/') . '/' . urlencode($kodeTransaksi) . '/status';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->get($url);

        if (! $response->successful()) {
            $message = $response->json('status_message') ?? $response->body();
            throw new RuntimeException('Gagal mengecek status ke Midtrans: ' . $message);
        }

        return $response->json() ?? [];
    }

    /**
     * Verify Midtrans webhook signature_key using SHA-512.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyWebhookSignature(array $payload): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($serverKey === '' || $orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Synchronize tr_Transaksi, tr_Order, ms_CustomOrder, and physical stock atomically.
     *
     * @param  array<string, mixed>  $payload
     */
    public function syncTransactionStatus(Transaksi $transaksi, array $payload): Transaksi
    {
        return DB::transaction(function () use ($transaksi, $payload) {
            $lockedTransaksi = Transaksi::query()
                ->whereKey($transaksi->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousStatus = $lockedTransaksi->status_pembayaran;
            $midtransStatus = (string) ($payload['transaction_status'] ?? 'pending');
            $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
            $paymentType = $payload['payment_type'] ?? $lockedTransaksi->payment_type;

            $mappedStatus = $this->mapPaymentStatus($midtransStatus, $fraudStatus);

            $lockedTransaksi->payment_type = is_string($paymentType) ? $paymentType : null;
            $lockedTransaksi->midtrans_response = $payload;
            $lockedTransaksi->status_pembayaran = $mappedStatus;

            if ($mappedStatus === 'paid' && $lockedTransaksi->tanggal_bayar === null) {
                $lockedTransaksi->tanggal_bayar = now();
            }

            $lockedTransaksi->save();

            $order = $lockedTransaksi->order()->with('details.produk')->first();
            $customOrder = $lockedTransaksi->customOrder;

            if ($mappedStatus === 'paid' && $previousStatus !== 'paid' && $order) {
                $this->handlePaidTransition($order, $customOrder !== null);
            }

            if ($customOrder) {
                if ($mappedStatus === 'paid' && $customOrder->status === 'menunggu_pembayaran') {
                    $customOrder->update(['status' => 'diproses']);
                } elseif (in_array($mappedStatus, ['failed', 'expired'], true) && $customOrder->status === 'menunggu_pembayaran') {
                    $customOrder->update(['status' => 'dibatalkan']);
                }
            }

            if ($order && in_array($mappedStatus, ['failed', 'expired'], true) && $order->order_status === 'pending') {
                $order->update(['order_status' => 'dibatalkan']);
            }

            return $lockedTransaksi->fresh(['order.details.produk', 'customOrder']);
        });
    }

    private function mapPaymentStatus(string $transactionStatus, string $fraudStatus): string
    {
        if ($transactionStatus === 'settlement') {
            return 'paid';
        }

        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'challenge' ? 'pending' : 'paid';
        }

        if ($transactionStatus === 'expire') {
            return 'expired';
        }

        if (in_array($transactionStatus, ['cancel', 'deny', 'failure'], true)) {
            return 'failed';
        }

        return 'pending';
    }

    private function handlePaidTransition(Order $order, bool $hasCustomOrder): void
    {
        $allDigital = ! $hasCustomOrder && $order->details->every(
            fn ($detail) => $detail->produk && $detail->produk->tipe_produk === 'digital'
        );

        foreach ($order->details as $detail) {
            if (! $detail->produk || $detail->produk->tipe_produk !== 'fisik') {
                continue;
            }

            $produk = $detail->produk()->lockForUpdate()->first();
            if ($produk && $produk->stok >= $detail->qty) {
                $produk->decrement('stok', $detail->qty);
            }
        }

        if ($order->order_status === 'pending') {
            $order->update([
                'order_status' => $allDigital ? 'selesai' : 'diproses',
            ]);
        }
    }
}
