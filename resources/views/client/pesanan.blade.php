@extends('layouts.app')

@section('title', 'Pesanan Saya - KaryaWikrama')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-20 pt-28 sm:px-6">
        <div class="flex flex-col justify-between gap-4 border-b border-stone-200 pb-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                    Akun Pembeli
                </p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900">
                    Pesanan Saya
                </h1>
            </div>
            <a href="{{ route('home') }}#karya" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800">
                Lihat Etalase Karya
            </a>
        </div>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-2xl border border-stone-200 bg-stone-50 p-10 text-center">
                <h2 class="text-lg font-semibold text-stone-900">Belum ada pesanan</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-stone-600">
                    Anda belum memiliki riwayat pemesanan karya TEFA. Jelajahi etalase untuk memesan produk atau layanan jasa siswa.
                </p>
                <a href="{{ route('home') }}#karya" class="mt-6 inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-5 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-orange-500 hover:text-orange-700">
                    Buka Etalase Karya
                </a>
            </div>
        @else
            <div class="mt-8 space-y-4">
                @foreach ($orders as $order)
                    @php
                        $firstDetail = $order->details->first();
                        $transaksi = $order->transaksi;
                        $payStatus = $transaksi?->status_pembayaran ?? 'pending';
                    @endphp
                    <article class="flex flex-col justify-between gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
                                <span class="font-semibold text-stone-900">{{ $order->invoice_number }}</span>
                                <span>{{ $order->tanggal_order?->format('d M Y H:i') }}</span>
                                @if ($transaksi?->tipe_order === 'with_custom')
                                    <span class="rounded border border-orange-200 bg-orange-50 px-2 py-0.5 font-semibold text-orange-700">Dengan Custom</span>
                                @endif
                            </div>
                            <h2 class="mt-1.5 text-lg font-semibold text-stone-900">
                                {{ $firstDetail?->produk?->nama_produk ?? 'Pesanan Karya' }}
                            </h2>
                            <p class="mt-1 text-sm text-stone-600">
                                Total: <strong class="text-stone-900">Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</strong>
                                | Pembayaran: <strong class="uppercase text-orange-700">{{ $payStatus }}</strong>
                                | Order: <strong class="uppercase text-stone-800">{{ $order->order_status }}</strong>
                            </p>
                        </div>

                        <a href="{{ route('pesanan.show', $order->invoice_number) }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-orange-700">
                            {{ $payStatus === 'pending' ? 'Bayar & Detail' : 'Lihat Detail' }}
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
