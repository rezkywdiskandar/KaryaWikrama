<?php

namespace App\Http\Controllers;

use App\Models\DataJurusan;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $jurusanList = DataJurusan::orderBy('id')->get();
        $produkList = Produk::with('jurusan')
            ->where('status', 'aktif')
            ->latest()
            ->get();

        return view('home', [
            'hero' => config('karyawikrama.hero'),
            'jurusanList' => $jurusanList,
            'produkList' => $produkList,
        ]);
    }

    public function filterKarya(Request $request): JsonResponse
    {
        $query = Produk::with('jurusan')->where('status', 'aktif');

        if ($request->filled('jurusan')) {
            $kode = $request->string('jurusan')->toString();
            $query->whereHas('jurusan', fn ($q) => $q->where('kode_jurusan', $kode));
        }

        if ($request->filled('tipe') && in_array($request->string('tipe')->toString(), ['fisik', 'digital', 'jasa'], true)) {
            $query->where('tipe_produk', $request->string('tipe')->toString());
        }

        if ($request->filled('q')) {
            $keyword = $request->string('q')->toString();
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        $items = $query->latest()->get()->map(function (Produk $produk) {
            return [
                'id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'deskripsi' => $produk->deskripsi,
                'tipe_produk' => $produk->tipe_produk,
                'harga' => (float) $produk->harga,
                'stok' => $produk->stok,
                'kode_jurusan' => $produk->jurusan?->kode_jurusan ?? 'TEFA',
                'gambar_url' => $produk->gambar ? asset('storage/' . $produk->gambar) : null,
                'detail_url' => route('karya.show', $produk->id),
            ];
        });

        return response()->json([
            'items' => $items,
        ]);
    }
}
