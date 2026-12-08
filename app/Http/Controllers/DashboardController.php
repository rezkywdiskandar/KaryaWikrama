<?php

namespace App\Http\Controllers;

use App\Models\DataJurusan;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function showKarya(int $id): View
    {
        $produk = Produk::with('jurusan')
            ->where('status', 'aktif')
            ->findOrFail($id);

        return view('karya.show', [
            'produk' => $produk,
        ]);
    }

    public function checkout(int $id): View|RedirectResponse
    {
        $produk = Produk::with('jurusan')
            ->where('status', 'aktif')
            ->findOrFail($id);

        return view('client.checkout-preview', [
            'produk' => $produk,
        ]);
    }

    public function clientPesanan(): View
    {
        $orders = Order::with(['details.produk', 'transaksi'])
            ->where('client_id', Auth::id())
            ->latest('tanggal_order')
            ->get();

        return view('client.pesanan', [
            'orders' => $orders,
        ]);
    }

    public function adminDashboard(): View
    {
        $stats = [
            'total_jurusan' => DataJurusan::count(),
            'total_produk' => Produk::count(),
            'total_order' => Order::count(),
            'total_paid' => (float) Transaksi::where('status_pembayaran', 'paid')->sum('total_bayar'),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
        ]);
    }
}
