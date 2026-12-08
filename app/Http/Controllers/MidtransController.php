<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtrans,
    ) {}

    public function notification(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (! $this->midtrans->verifyWebhookSignature($payload)) {
            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        $kodeTransaksi = (string) ($payload['order_id'] ?? '');
        $transaksi = Transaksi::where('kode_transaksi', $kodeTransaksi)->first();

        if (! $transaksi) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $updated = $this->midtrans->syncTransactionStatus($transaksi, $payload);

        return response()->json([
            'message' => 'Notifikasi Midtrans berhasil diproses.',
            'kode_transaksi' => $updated->kode_transaksi,
            'status_pembayaran' => $updated->status_pembayaran,
        ]);
    }
}
