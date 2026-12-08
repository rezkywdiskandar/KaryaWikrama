@extends('layouts.app')

@section('title', 'Dashboard Admin TEFA - KaryaWikrama')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-20 pt-28 sm:px-6">
        <div class="flex flex-col justify-between gap-4 border-b border-stone-200 pb-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                    Panel Pengelola TEFA
                </p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900">
                    Dashboard Admin KaryaWikrama
                </h1>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.etalase.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800">
                    Kelola Etalase Karya
                </a>
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700">
                    Lihat Halaman Publik
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Jurusan Terdaftar</p>
                <p class="mt-2 text-3xl font-semibold text-stone-900">{{ $stats['total_jurusan'] }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Total Karya / Produk</p>
                <p class="mt-2 text-3xl font-semibold text-stone-900">{{ $stats['total_produk'] }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500">Total Pesanan</p>
                <p class="mt-2 text-3xl font-semibold text-stone-900">{{ $stats['total_order'] }}</p>
            </div>
            <div class="rounded-2xl border border-orange-200 bg-orange-50/70 p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-orange-800">Pendapatan Lunas</p>
                <p class="mt-2 text-2xl font-bold text-orange-700">
                    Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}
                </p>
            </div>
        </div>
    </section>
@endsection
