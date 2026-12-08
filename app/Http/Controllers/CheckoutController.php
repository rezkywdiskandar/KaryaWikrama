<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtrans,
    ) {}

    public function show(int $id): View
    {
        $produk = Produk::with('jurusan')
            ->where('status', 'aktif')
            ->findOrFail($id);

        return view('client.checkout', [
            'produk' => $produk,
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request, int $id): RedirectResponse // validasi input order
    {
        $produk = Produk::with('jurusan')
            ->where('status', 'aktif')
            ->findOrFail($id);

        $isFisik = $produk->tipe_produk === 'fisik';
        $isJasa = $produk->tipe_produk === 'jasa';
        $pakaiCustom = $isJasa || $request->boolean('pakai_custom');

        $rules = [
            'qty' => $isFisik ? ['required', 'integer', 'min:1'] : ['nullable', 'integer', 'min:1', 'max:1'],
            'catatan_pembeli' => ['nullable', 'string', 'max:1000'],
            'alamat_pengiriman' => $isFisik ? ['required', 'string', 'max:1000'] : ['nullable', 'string', 'max:1000'],
            'no_hp_penerima' => $isFisik ? ['required', 'string', 'max:20'] : ['nullable', 'string', 'max:20'],
        ];

        if ($pakaiCustom) {
            $rules['title'] = ['required', 'string', 'max:150'];
            $rules['tipe_layanan'] = ['required', 'string', 'max:100'];
            $rules['deskripsi_kebutuhan'] = ['required', 'string', 'max:3000'];
            $rules['deadline'] = ['nullable', 'date', 'after_or_equal:today'];
            $rules['file_referensi'] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,zip', 'max:5120'];
        }

        $validated = $request->validate($rules, [
            'qty.required' => 'Jumlah pesanan wajib diisi.',
            'qty.min' => 'Jumlah pesanan minimal 1.',
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi untuk produk fisik.',
            'no_hp_penerima.required' => 'Nomor HP penerima wajib diisi untuk produk fisik.',
            'title.required' => 'Judul permintaan custom wajib diisi.',
            'tipe_layanan.required' => 'Tipe layanan custom wajib diisi.',
            'deskripsi_kebutuhan.required' => 'Deskripsi kebutuhan custom wajib diisi.',
            'deadline.after_or_equal' => 'Tanggal deadline tidak boleh di masa lalu.',
            'file_referensi.mimes' => 'File referensi harus berupa PDF, JPG, PNG, atau ZIP.',
            'file_referensi.max' => 'Ukuran file referensi maksimal 5 MB.',
        ]);

        $qty = $isFisik ? (int) $validated['qty'] : 1;
        $user = $request->user();

        $fileReferensiPath = null;
        if ($pakaiCustom && $request->hasFile('file_referensi')) {
            $fileReferensiPath = $request->file('file_referensi')->store('referensi_custom', 'public');
        }

        [$order, $transaksi, $lockedProduk] = DB::transaction(function () use (
            $produk,
            $qty,
            $user,
            $validated,
            $isFisik,
            $pakaiCustom,
            $fileReferensiPath,
        ) {
            $lockedProduk = Produk::query()
                ->whereKey($produk->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($isFisik && $lockedProduk->stok < $qty) {
                throw ValidationException::withMessages([
                    'qty' => 'Stok produk tidak mencukupi (tersisa ' . $lockedProduk->stok . ' unit).',
                ]);
            }

            $hargaSatuan = (float) $lockedProduk->harga;
            $totalHarga = $hargaSatuan * $qty;
            $invoiceNumber = 'INV-KW-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            $kodeTransaksi = 'TRX-KW-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

            $order = Order::create([
                'client_id' => $user->id,
                'invoice_number' => $invoiceNumber,
                'total_harga' => $totalHarga,
                'order_status' => 'pending',
                'alamat_pengiriman' => $validated['alamat_pengiriman'] ?? null,
                'no_hp_penerima' => $validated['no_hp_penerima'] ?? $user->no_hp,
                'catatan_pembeli' => $validated['catatan_pembeli'] ?? null,
                'tanggal_order' => now(),
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'produk_id' => $lockedProduk->id,
                'qty' => $qty,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $totalHarga,
            ]);

            $customOrder = null;
            if ($pakaiCustom) {
                $customOrder = CustomOrder::create([
                    'client_id' => $user->id,
                    'jurusan_id' => $lockedProduk->jurusan_id,
                    'title' => $validated['title'],
                    'tipe_layanan' => $validated['tipe_layanan'],
                    'deskripsi_kebutuhan' => $validated['deskripsi_kebutuhan'],
                    'file_referensi' => $fileReferensiPath,
                    'harga' => $totalHarga,
                    'tanggal_pesanan' => now(),
                    'deadline' => $validated['deadline'] ?? null,
                    'status' => 'menunggu_pembayaran',
                ]);
            }

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'tipe_order' => $customOrder ? 'with_custom' : 'regular',
                'order_id' => $order->id,
                'custom_order_id' => $customOrder?->id,
                'tipe_pembayaran' => 'midtrans_snap',
                'status_pembayaran' => 'pending',
                'total_bayar' => $totalHarga,
            ]);

            return [$order, $transaksi, $lockedProduk];
        });

        try {
            $snap = $this->midtrans->createSnapTransaction($transaksi, $order, $user, [
                [
                    'id' => (string) $lockedProduk->id,
                    'price' => (int) round((float) $lockedProduk->harga),
                    'quantity' => $qty,
                    'name' => Str::limit($lockedProduk->nama_produk, 50, ''),
                ],
            ]);

            $transaksi->update([
                'snap_token' => $snap['token'],
            ]);
            
            return redirect()
                ->route('pesanan.show', $order->invoice_number)
                ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran melalui Midtrans.');
        } catch (Throwable $e) {
            return redirect()
                ->route('pesanan.show', $order->invoice_number)
                ->with('error', 'Pesanan tercatat, namun token Midtrans gagal dibuat: ' . $e->getMessage());
        }
    }
}
