<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtrans,
    ) {}

    public function index(): View // daftar pesanan milik user
    {
        $orders = Order::with(['details.produk.jurusan', 'transaksi.customOrder'])
            ->where('client_id', Auth::id())
            ->latest('tanggal_order')
            ->get();

        return view('client.pesanan', [
            'orders' => $orders,
        ]);
    }

    public function show(string $invoiceNumber): View // detail pesanan + info pembayaran
    {
        $order = $this->findAuthorizedOrder($invoiceNumber);
        $transaksi = $order->transaksi;

        $snapRedirectUrl = null;
        if ($transaksi && $transaksi->snap_token) {
            $snapRedirectUrl = rtrim((string) config('midtrans.snap_redirect_base_url'), '/')
                . '/' . $transaksi->snap_token;
        }

        return view('client.pesanan-show', [
            'order' => $order,
            'transaksi' => $transaksi,
            'customOrder' => $transaksi?->customOrder,
            'snapRedirectUrl' => $snapRedirectUrl,
            'midtransClientKey' => (string) config('midtrans.client_key'),
            'midtransSnapJsUrl' => (string) config('midtrans.snap_js_url'),
        ]);
    }

    public function checkStatus(string $invoiceNumber): RedirectResponse
    {
        $order = $this->findAuthorizedOrder($invoiceNumber);
        $transaksi = $order->transaksi;

        if (! $transaksi) {
            return back()->with('error', 'Data transaksi tidak ditemukan untuk pesanan ini.');
        }

        try {
            $payload = $this->midtrans->fetchTransactionStatus($transaksi->kode_transaksi);
            $updated = $this->midtrans->syncTransactionStatus($transaksi, $payload);

            return back()->with(
                'success',
                'Status pembayaran diperbarui dari Midtrans: ' . strtoupper($updated->status_pembayaran) . '.'
            );
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function retrySnap(string $invoiceNumber): RedirectResponse // buat ulang token pembayaran
    {
        $order = $this->findAuthorizedOrder($invoiceNumber);
        $transaksi = $order->transaksi;

        if (! $transaksi || $transaksi->status_pembayaran !== 'pending') {
            return back()->with('error', 'Token pembayaran hanya dapat dibuat ulang untuk transaksi pending.');
        }

        $items = $order->details->map(function (OrderDetail $detail) {
            return [
                'id' => (string) $detail->produk_id,
                'price' => (int) round((float) $detail->harga_satuan),
                'quantity' => (int) $detail->qty,
                'name' => Str::limit($detail->produk?->nama_produk ?? 'Produk TEFA', 50, ''),
            ];
        })->values()->all();

        try {
            $snap = $this->midtrans->createSnapTransaction($transaksi, $order, $order->client, $items);
            $transaksi->update(['snap_token' => $snap['token']]);

            return back()->with('success', 'Token pembayaran Midtrans berhasil dibuat.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function downloadDigital(string $invoiceNumber, int $detailId): BinaryFileResponse|RedirectResponse // unduh file produk digital
    {
        $order = $this->findAuthorizedOrder($invoiceNumber);

        if (! $order->transaksi || $order->transaksi->status_pembayaran !== 'paid') {
            return back()->with('error', 'File digital hanya dapat diunduh setelah pembayaran berstatus lunas.');
        }

        $detail = $order->details->firstWhere('id', $detailId);
        if (! $detail || ! $detail->produk || $detail->produk->tipe_produk !== 'digital' || ! $detail->produk->file_produk) {
            abort(404, 'File digital tidak tersedia.');
        }

        $file = $detail->produk->file_produk;
        if (Str::startsWith($file, ['http://', 'https://'])) {
            return redirect()->away($file);
        }

        if (! Storage::disk('public')->exists($file)) {
            abort(404, 'Berkas karya digital tidak ditemukan di penyimpanan.');
        }

        return response()->download(Storage::disk('public')->path($file));
    }

    private function findAuthorizedOrder(string $invoiceNumber): Order // pastikan user hanya akses pesanannya sendiri
    {
        $order = Order::with([
            'client',
            'details.produk.jurusan',
            'transaksi.customOrder.jurusan',
            'transaksi.customOrder.statusLogs.updater',
        ])->where('invoice_number', $invoiceNumber)->firstOrFail();

        $user = Auth::user();
        if (! $user instanceof User || ($order->client_id !== $user->id && ! $user->isAdmin())) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        return $order;
    }
}
