@extends('layouts.app')

@section('title', 'Kelola Etalase Karya - Admin KaryaWikrama')

@section('content')
    <section class="mx-auto max-w-7xl px-4 pb-20 pt-28 sm:px-6">
        <div class="flex flex-col justify-between gap-4 border-b border-stone-200 pb-6 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
                    Kembali ke Dashboard Admin
                </a>
                <h1 class="mt-1 text-3xl font-semibold tracking-tight text-stone-900">
                    Kelola Etalase Karya
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Tambah, perbarui, aktifkan, atau hapus produk fisik, file digital, dan layanan jasa TEFA.
                </p>
            </div>
            <a href="{{ route('admin.etalase.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800">
                Tambah Karya Baru
            </a>
        </div>

        @if (session('success'))
            <div role="status" class="mt-6 rounded-xl border border-orange-300 bg-orange-50 p-4 text-sm text-orange-900">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mt-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.etalase.index') }}" method="GET" class="mt-6 grid gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
            <div>
                <label for="jurusan_id" class="mb-1.5 block text-xs font-medium text-stone-700">Jurusan</label>
                <select id="jurusan_id" name="jurusan_id" class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3 text-sm text-stone-900">
                    <option value="">Semua Jurusan</option>
                    @foreach ($jurusanList as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected(request('jurusan_id') == $jurusan->id)>
                            {{ $jurusan->kode_jurusan }} - {{ $jurusan->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tipe" class="mb-1.5 block text-xs font-medium text-stone-700">Tipe Karya</label>
                <select id="tipe" name="tipe" class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3 text-sm text-stone-900">
                    <option value="">Semua Tipe</option>
                    <option value="fisik" @selected(request('tipe') === 'fisik')>Produk Fisik</option>
                    <option value="digital" @selected(request('tipe') === 'digital')>File Digital</option>
                    <option value="jasa" @selected(request('tipe') === 'jasa')>Layanan Jasa</option>
                </select>
            </div>

            <div>
                <label for="q" class="mb-1.5 block text-xs font-medium text-stone-700">Cari Judul</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ request('q') }}"
                    placeholder="Nama karya..."
                    class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                />
            </div>

            <div class="flex gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-orange-700 px-4 text-sm font-semibold text-white transition-colors hover:bg-orange-800">
                    Cari
                </button>
                <a href="{{ route('admin.etalase.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-4 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700">
                    Reset
                </a>
            </div>
        </form>

        @if ($produkList->isEmpty())
            <div class="mt-8 rounded-2xl border border-stone-200 bg-stone-50 p-10 text-center">
                <h2 class="text-lg font-semibold text-stone-900">Belum ada produk etalase yang sesuai</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-stone-600">
                    Tambahkan karya baru untuk jurusan TEFA atau reset filter pencarian di atas.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('admin.etalase.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-800">
                        Tambah Karya Baru
                    </a>
                    <a href="{{ route('admin.etalase.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-5 py-2 text-sm font-medium text-stone-800 hover:border-orange-500">
                        Reset Filter
                    </a>
                </div>
            </div>
        @else
            <div class="mt-8 space-y-4">
                @foreach ($produkList as $produk)
                    <article class="flex flex-col justify-between gap-5 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:p-5">
                        <div class="flex items-start gap-4">
                            <div class="h-20 w-28 shrink-0 overflow-hidden rounded-xl border border-stone-200 bg-stone-100">
                                @if ($produk->gambar)
                                    <img
                                        src="{{ asset('storage/' . $produk->gambar) }}"
                                        alt="{{ $produk->nama_produk }}"
                                        width="160"
                                        height="112"
                                        class="h-full w-full object-cover"
                                    />
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[10px] font-semibold uppercase tracking-wider text-stone-500">
                                        [NO FOTO]
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-semibold text-orange-700">{{ $produk->jurusan?->kode_jurusan ?? '-' }}</span>
                                    <span class="rounded border border-stone-200 bg-stone-100 px-2 py-0.5 uppercase text-stone-700">{{ $produk->tipe_produk }}</span>
                                </div>
                                <h2 class="mt-1.5 text-base font-semibold text-stone-900">
                                    {{ $produk->nama_produk }}
                                </h2>
                                <p class="mt-1 text-sm text-stone-600">
                                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                                    <span class="text-stone-400">|</span>
                                    Stok: {{ $produk->stok }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:shrink-0">
                            <a href="{{ route('admin.etalase.edit', $produk->id) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-orange-500 hover:text-orange-700">
                                Edit
                            </a>
                            <form action="{{ route('admin.etalase.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('Hapus karya {{ addslashes($produk->nama_produk) }} dari etalase?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-sm font-medium text-red-700 transition-colors hover:bg-red-600 hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $produkList->links() }}
            </div>
        @endif
    </section>
@endsection
