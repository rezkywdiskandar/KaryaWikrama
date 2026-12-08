@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
        <ul class="list-disc space-y-1 pl-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="jurusan_id" class="mb-1.5 block text-sm font-medium text-stone-800">
                Jurusan TEFA
            </label>
            <select id="jurusan_id" name="jurusan_id" required class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900">
                <option value="">Pilih Jurusan</option>
                @foreach ($jurusanList as $jurusan)
                    <option value="{{ $jurusan->id }}" @selected(old('jurusan_id', $produk->jurusan_id) == $jurusan->id)>
                        {{ $jurusan->kode_jurusan }} - {{ $jurusan->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="tipe_produk" class="mb-1.5 block text-sm font-medium text-stone-800">
                Tipe Karya
            </label>
            <select id="tipe_produk" name="tipe_produk" required class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900">
                <option value="fisik" @selected(old('tipe_produk', $produk->tipe_produk) === 'fisik')>Produk Fisik (Dikirim)</option>
                <option value="digital" @selected(old('tipe_produk', $produk->tipe_produk) === 'digital')>File Digital (Unduhan)</option>
                <option value="jasa" @selected(old('tipe_produk', $produk->tipe_produk) === 'jasa')>Layanan Jasa (Brief Custom)</option>
            </select>
        </div>
    </div>

    <div>
        <label for="nama_produk" class="mb-1.5 block text-sm font-medium text-stone-800">
            Nama Karya / Layanan
        </label>
        <input
            id="nama_produk"
            name="nama_produk"
            type="text"
            required
            maxlength="150"
            value="{{ old('nama_produk', $produk->nama_produk) }}"
            placeholder="Contoh: Jasa Pembuatan Website Landing Page"
            class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
        />
    </div>

    <div>
        <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-stone-800">
            Deskripsi Lengkap
        </label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            required
            class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-500"
            placeholder="Jelaskan spesifikasi, cakupan layanan, atau detail karya siswa"
        >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="harga" class="mb-1.5 block text-sm font-medium text-stone-800">
                Harga (Rp)
            </label>
            <input
                id="harga"
                name="harga"
                type="number"
                min="0"
                step="100"
                required
                value="{{ old('harga', $produk->harga !== null ? (int) $produk->harga : 0) }}"
                class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900"
            />
        </div>

        <div>
            <label for="stok" class="mb-1.5 block text-sm font-medium text-stone-800">
                Stok / Kuota
            </label>
            <input
                id="stok"
                name="stok"
                type="number"
                min="0"
                required
                value="{{ old('stok', $produk->stok ?? 10) }}"
                class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900"
            />
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-stone-50 p-4">
        <label for="gambar" class="mb-1.5 block text-sm font-medium text-stone-800">
            Foto Karya (JPG, PNG, WEBP, maks 2 MB)
        </label>
        @if ($produk->gambar)
            <div class="mb-3 flex flex-wrap items-center gap-4">
                <img
                    src="{{ asset('storage/' . $produk->gambar) }}"
                    alt="{{ $produk->nama_produk }}"
                    width="120"
                    height="84"
                    class="h-20 w-28 rounded-lg border border-stone-200 object-cover"
                />
                <label for="hapus_gambar" class="inline-flex min-h-[44px] items-center gap-2 text-xs text-stone-700">
                    <input id="hapus_gambar" name="hapus_gambar" type="checkbox" value="1" class="h-4 w-4 accent-orange-600" />
                    <span>Hapus foto saat ini</span>
                </label>
            </div>
        @endif
        <input
            id="gambar"
            name="gambar"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="block min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-orange-700 hover:file:bg-orange-100"
        />
    </div>

    <div id="digital-file-section" class="{{ old('tipe_produk', $produk->tipe_produk) === 'digital' ? '' : 'hidden' }} space-y-4 rounded-xl border border-orange-200 bg-orange-50/50 p-4">
        <p class="text-sm font-semibold text-orange-800">Pengaturan File Digital (Opsional)</p>
        @if ($produk->file_produk)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-stone-700">
                <span>File/tautan saat ini: <strong class="text-stone-900">{{ $produk->file_produk }}</strong></span>
                <label for="hapus_file_produk" class="inline-flex min-h-[44px] items-center gap-2">
                    <input id="hapus_file_produk" name="hapus_file_produk" type="checkbox" value="1" class="h-4 w-4 accent-orange-600" />
                    <span>Hapus file digital</span>
                </label>
            </div>
        @endif
        <div>
            <label for="file_produk_upload" class="mb-1.5 block text-xs font-medium text-stone-700">
                Unggah File Karya (PDF, ZIP, RAR, JPG, PNG, maks 10 MB)
            </label>
            <input
                id="file_produk_upload"
                name="file_produk_upload"
                type="file"
                accept=".pdf,.zip,.rar,.jpg,.jpeg,.png"
                class="block min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-orange-700 hover:file:bg-orange-100"
            />
        </div>
        <div>
            <label for="file_produk_url" class="mb-1.5 block text-xs font-medium text-stone-700">
                Atau Tautan Eksternal (Google Drive / GitHub / Figma)
            </label>
            <input
                id="file_produk_url"
                name="file_produk_url"
                type="url"
                value="{{ old('file_produk_url', \Illuminate\Support\Str::startsWith($produk->file_produk ?? '', ['http://', 'https://']) ? $produk->file_produk : '') }}"
                placeholder="https://..."
                class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
            />
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('admin.etalase.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700">
            Batal
        </a>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tipeSelect = document.getElementById('tipe_produk');
            const digitalSection = document.getElementById('digital-file-section');
            if (!tipeSelect || !digitalSection) return;

            const toggleDigital = () => {
                digitalSection.classList.toggle('hidden', tipeSelect.value !== 'digital');
            };
            tipeSelect.addEventListener('change', toggleDigital);
            toggleDigital();
        });
    </script>
@endpush
