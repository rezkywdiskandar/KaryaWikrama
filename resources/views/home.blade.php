@extends('layouts.app')

@section('title', 'KaryaWikrama - Galeri & Pemesanan Karya TEFA SMK Wikrama')

@section('content')
    <x-spatial-depth-hero :hero="$hero" />

    {{-- Section 2: 7 Kompetensi Keahlian TEFA --}}
    <section id="jurusan" class="border-t border-stone-200 bg-stone-50 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                        Unit Teaching Factory
                    </p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">
                        Tujuh Jurusan, Satu Etalase Karya
                    </h2>
                </div>
                <p class="text-sm leading-relaxed text-stone-600 lg:col-span-5 sm:text-base">
                    Pilih kompetensi keahlian di bawah ini untuk langsung menyaring karya produk fisik, aset digital, maupun layanan jasa siswa pada etalase.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($jurusanList as $jurusan)
                    <button
                        type="button"
                        data-select-jurusan="{{ $jurusan->kode_jurusan }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white text-left shadow-sm transition-all hover:border-orange-400 hover:shadow-md"
                    >
                        <div class="relative aspect-[4/5] w-full overflow-hidden border-b border-stone-200 bg-stone-100">
                            @if ($jurusan->logo)
                                <img
                                    src="{{ asset($jurusan->logo) }}"
                                    alt="{{ $jurusan->kode_jurusan }} - {{ $jurusan->nama_jurusan }}"
                                    width="640"
                                    height="800"
                                    loading="lazy"
                                    class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                                />
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-stone-100 px-4 text-center">
                                    <span class="rounded-md border border-stone-300 bg-white px-2.5 py-1 text-xs font-semibold tracking-wider text-stone-600">
                                        [FOTO {{ $jurusan->kode_jurusan }}]
                                    </span>
                                    <span class="text-xs text-stone-500">Foto jurusan belum diunggah</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-lg font-bold tracking-tight text-orange-700 group-hover:text-orange-600">
                                    {{ $jurusan->kode_jurusan }}
                                </span>
                            </div>
                            <div class="mt-3">
                                <h3 class="text-sm font-semibold text-stone-900">
                                    {{ $jurusan->nama_jurusan }}
                                </h3>
                                @if ($jurusan->deskripsi)
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-stone-600">
                                        {{ $jurusan->deskripsi }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 3: Etalase Karya Siswa (Filterable + UI States: Grid, Loading, Empty, Error) --}}
    <section id="karya" class="border-t border-stone-200 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-6 border-b border-stone-200 pb-8 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                        Katalog Terpadu
                    </p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">
                        Etalase Karya Siswa
                    </h2>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-end">
                    <div>
                        <label for="filter-jurusan" class="mb-1.5 block text-xs font-medium text-stone-700">
                            Jurusan
                        </label>
                        <select
                            id="filter-jurusan"
                            class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 sm:w-48"
                        >
                            <option value="">Semua Jurusan</option>
                            @foreach ($jurusanList as $jurusan)
                                <option value="{{ $jurusan->kode_jurusan }}">
                                    {{ $jurusan->kode_jurusan }} - {{ $jurusan->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filter-search" class="mb-1.5 block text-xs font-medium text-stone-700">
                            Cari Karya
                        </label>
                        <input
                            id="filter-search"
                            type="search"
                            placeholder="Nama karya atau layanan..."
                            class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500 sm:w-60"
                        />
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-2" role="group" aria-label="Filter tipe karya">
                <button
                    type="button"
                    data-filter-tipe=""
                    aria-pressed="true"
                    class="min-h-[44px] rounded-lg bg-orange-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800"
                >
                    Semua Tipe
                </button>
                <button
                    type="button"
                    data-filter-tipe="fisik"
                    aria-pressed="false"
                    class="min-h-[44px] rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700"
                >
                    Produk Fisik
                </button>
                <button
                    type="button"
                    data-filter-tipe="digital"
                    aria-pressed="false"
                    class="min-h-[44px] rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700"
                >
                    File Digital
                </button>
                <button
                    type="button"
                    data-filter-tipe="jasa"
                    aria-pressed="false"
                    class="min-h-[44px] rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700"
                >
                    Layanan Jasa
                </button>
            </div>

            {{-- State 1: Data Grid --}}
            <div
                id="karya-grid"
                class="{{ $produkList->isEmpty() ? 'hidden' : '' }} mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
            >
                @foreach ($produkList as $produk)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition-all hover:border-orange-300 hover:shadow-md">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-stone-100">
                            @if ($produk->gambar)
                                <img
                                    src="{{ asset('storage/' . $produk->gambar) }}"
                                    alt="{{ $produk->nama_produk }}"
                                    width="640"
                                    height="420"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-stone-100 text-xs font-medium uppercase tracking-wider text-stone-500">
                                    [FOTO KARYA]
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2 text-xs text-stone-500">
                                <span class="font-semibold text-orange-700">
                                    {{ $produk->jurusan?->kode_jurusan ?? 'TEFA' }}
                                </span>
                                <span>
                                    @if ($produk->tipe_produk === 'fisik')
                                        Stok: {{ $produk->stok }}
                                    @elseif ($produk->tipe_produk === 'digital')
                                        File Digital
                                    @else
                                        Layanan Jasa
                                    @endif
                                </span>
                            </div>
                            <h3 class="mt-2 text-lg font-semibold text-stone-900">
                                {{ $produk->nama_produk }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-stone-600">
                                {{ $produk->deskripsi }}
                            </p>
                            <div class="mt-auto flex items-center justify-between gap-3 pt-5">
                                <span class="text-base font-semibold text-stone-900">
                                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                                </span>
                                <a
                                    href="{{ route('karya.show', $produk->id) }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-orange-700"
                                >
                                    Lihat &amp; Pesan
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- State 2: Loading State --}}
            <div id="karya-loading" aria-live="polite" class="mt-8 hidden rounded-2xl border border-stone-200 bg-stone-50 p-10 text-center">
                <div class="mx-auto h-7 w-7 animate-spin rounded-full border-2 border-stone-200 border-t-orange-600"></div>
                <p class="mt-4 text-sm font-medium text-stone-700">Memuat daftar karya...</p>
            </div>

            {{-- State 3: Empty State --}}
            <div
                id="karya-empty"
                class="{{ $produkList->isEmpty() ? '' : 'hidden' }} mt-8 rounded-2xl border border-stone-200 bg-stone-50 p-10 text-center"
            >
                <h3 class="text-lg font-semibold text-stone-900">Belum ada karya yang ditampilkan</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-stone-600">
                    Karya project siswa dari database akan muncul di sini setelah dipublikasikan oleh Admin TEFA, atau coba ubah filter pencarian Anda.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <button
                        type="button"
                        data-reset-filter
                        class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-orange-500 hover:text-orange-700"
                    >
                        Reset Filter
                    </button>
                    @guest
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-orange-800"
                        >
                            Masuk ke Akun
                        </a>
                    @endguest
                </div>
            </div>

            {{-- State 4: Error State --}}
            <div id="karya-error" role="alert" class="mt-8 hidden rounded-2xl border border-red-300 bg-red-50 p-8 text-center">
                <h3 class="text-base font-semibold text-red-900">Gagal memuat data karya</h3>
                <p class="mt-1 text-sm text-red-700">Terjadi kendala saat mengambil daftar karya dari server.</p>
                <button
                    id="karya-retry-btn"
                    type="button"
                    class="mt-5 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-red-700"
                >
                    Coba Lagi
                </button>
            </div>
        </div>
    </section>
@endsection
