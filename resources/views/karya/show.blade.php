@extends('layouts.app')

@section('title', $produk->nama_produk . ' - KaryaWikrama')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-20 pt-28 sm:px-6">
        <a href="{{ route('home') }}#karya" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
            Kembali ke Etalase Karya
        </a>

        <div class="mt-6 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="aspect-[16/11] w-full overflow-hidden rounded-2xl border border-stone-200 bg-stone-100 shadow-sm">
                    @if ($produk->gambar)
                        <img
                            src="{{ asset('storage/' . $produk->gambar) }}"
                            alt="{{ $produk->nama_produk }}"
                            width="960"
                            height="660"
                            class="h-full w-full object-cover"
                        />
                    @else
                        <div class="flex h-full w-full items-center justify-center text-xs font-medium uppercase tracking-wider text-stone-500">
                            [FOTO KARYA]
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex flex-col lg:col-span-5">
                <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-wider">
                    <span class="text-orange-700">{{ $produk->jurusan?->kode_jurusan ?? 'TEFA' }}</span>
                    <span class="text-stone-400">/</span>
                    <span class="text-stone-600">{{ strtoupper($produk->tipe_produk) }}</span>
                </div>

                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900">
                    {{ $produk->nama_produk }}
                </h1>

                <p class="mt-4 text-2xl font-bold text-orange-600">
                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                </p>

                <p class="mt-5 whitespace-pre-line text-sm leading-relaxed text-stone-600 sm:text-base">
                    {{ $produk->deskripsi }}
                </p>

                @if ($produk->tipe_produk === 'fisik')
                    <p class="mt-4 text-sm text-stone-600">
                        Ketersediaan stok: <strong class="text-stone-900">{{ $produk->stok }}</strong> unit
                    </p>
                @endif

                <div class="mt-8 border-t border-stone-200 pt-6">
                    @if ($produk->tipe_produk === 'fisik' && $produk->stok < 1)
                        <button
                            type="button"
                            disabled
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-stone-200 px-6 py-3 text-sm font-semibold text-stone-500"
                        >
                            Stok Habis
                        </button>
                    @else
                        <a
                            href="{{ route('checkout.show', $produk->id) }}"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800"
                        >
                            Pesan Sekarang
                        </a>
                        @guest
                            <p class="mt-2 text-center text-xs text-stone-500">
                                Anda akan diminta masuk terlebih dahulu sebelum melanjutkan pembayaran.
                            </p>
                        @endguest
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
