<?php

namespace App\Http\Controllers;

use App\Models\DataJurusan;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminProdukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produk::with('jurusan')->latest();

        if ($request->filled('jurusan_id')) {
            $query->where('jurusan_id', $request->integer('jurusan_id'));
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

        return view('admin.etalase.index', [
            'produkList' => $query->paginate(12)->withQueryString(),
            'jurusanList' => DataJurusan::orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.etalase.create', [
            'produk' => new Produk(['tipe_produk' => 'fisik', 'status' => 'aktif', 'stok' => 10]),
            'jurusanList' => DataJurusan::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduk($request);

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('produk_gambar', 'public')
            : null;

        $fileProduk = $this->resolveDigitalFile($request, null);

        Produk::create([
            'user_id' => Auth::id(),
            'jurusan_id' => $validated['jurusan_id'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'],
            'tipe_produk' => $validated['tipe_produk'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'gambar' => $gambarPath,
            'file_produk' => $fileProduk,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('admin.etalase.index')
            ->with('success', 'Karya etalase berhasil ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        return view('admin.etalase.edit', [
            'produk' => $produk,
            'jurusanList' => DataJurusan::orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $this->validateProduk($request);

        $gambarPath = $produk->gambar;
        if ($request->boolean('hapus_gambar') && $gambarPath) {
            $this->deleteLocalFile($gambarPath);
            $gambarPath = null;
        }
        if ($request->hasFile('gambar')) {
            $this->deleteLocalFile($gambarPath);
            $gambarPath = $request->file('gambar')->store('produk_gambar', 'public');
        }

        $fileProduk = $this->resolveDigitalFile($request, $produk->file_produk);
        if ($validated['tipe_produk'] !== 'digital' && $request->boolean('hapus_file_produk')) {
            $this->deleteLocalFile($produk->file_produk);
            $fileProduk = null;
        }

        $produk->update([
            'jurusan_id' => $validated['jurusan_id'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'],
            'tipe_produk' => $validated['tipe_produk'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'gambar' => $gambarPath,
            'file_produk' => $fileProduk,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('admin.etalase.index')
            ->with('success', 'Data karya etalase berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->orderDetails()->exists()) {
            return back()->with(
                'error',
                'Produk "' . $produk->nama_produk . '" sudah memiliki riwayat pesanan sehingga tidak dapat dihapus.'
            );
        }

        $this->deleteLocalFile($produk->gambar);
        $this->deleteLocalFile($produk->file_produk);
        $produk->delete();

        return redirect()
            ->route('admin.etalase.index')
            ->with('success', 'Produk etalase berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduk(Request $request): array
    {
        return $request->validate([
            'jurusan_id' => ['required', 'exists:ms_DataJurusan,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'tipe_produk' => ['required', 'in:fisik,digital,jasa'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file_produk_upload' => ['nullable', 'file', 'mimes:pdf,zip,rar,jpg,jpeg,png', 'max:10240'],
            'file_produk_url' => ['nullable', 'url', 'max:255'],
        ], [
            'jurusan_id.required' => 'Jurusan wajib dipilih.',
            'nama_produk.required' => 'Nama karya/produk wajib diisi.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'tipe_produk.required' => 'Tipe produk wajib dipilih.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'gambar.image' => 'File foto karya harus berupa gambar.',
            'gambar.max' => 'Ukuran foto karya maksimal 2 MB.',
            'file_produk_upload.mimes' => 'File digital harus berformat PDF, ZIP, RAR, JPG, atau PNG.',
            'file_produk_upload.max' => 'Ukuran file digital maksimal 10 MB.',
            'file_produk_url.url' => 'Tautan file digital harus berupa URL yang valid.',
        ]);
    }

    private function resolveDigitalFile(Request $request, ?string $current): ?string
    {
        if ($request->boolean('hapus_file_produk')) {
            $this->deleteLocalFile($current);
            $current = null;
        }

        if ($request->hasFile('file_produk_upload')) {
            $this->deleteLocalFile($current);

            return $request->file('file_produk_upload')->store('produk_digital', 'public');
        }

        if ($request->filled('file_produk_url')) {
            $this->deleteLocalFile($current);

            return $request->string('file_produk_url')->toString();
        }

        return $current;
    }

    private function deleteLocalFile(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
