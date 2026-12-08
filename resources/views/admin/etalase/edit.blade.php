@extends('layouts.app')

@section('title', 'Edit ' . $produk->nama_produk . ' - Admin KaryaWikrama')

@section('content')
    <section class="mx-auto max-w-3xl px-4 pb-20 pt-28 sm:px-6">
        <a href="{{ route('admin.etalase.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
            Kembali ke Kelola Etalase
        </a>

        <div class="mt-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                Admin Etalase
            </p>
            <h1 class="mt-2 text-2xl font-semibold text-stone-900">
                Edit Karya: {{ $produk->nama_produk }}
            </h1>

            <form action="{{ route('admin.etalase.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="mt-6">
                @csrf
                @method('PUT')
                @include('admin.etalase._form', ['submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </section>
@endsection
