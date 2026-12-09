@extends('layouts.app')

@section('title', 'Masuk - KaryaWikrama')

@section('content')
    <section class="flex min-h-[calc(100svh-4rem)] items-center justify-center bg-stone-50 px-4 pb-16 pt-28 sm:px-6">
        <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                Akses Akun
            </p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-stone-900">
                Masuk ke KaryaWikrama
            </h1>
            <p class="mt-2 text-sm text-stone-600">
                Masuk untuk memesan karya siswa, memantau progres custom order, atau mengelola etalase TEFA.
            </p>

            @if (session('error'))
                <div role="alert" class="mt-5 rounded-xl border border-orange-300 bg-orange-50 p-3.5 text-sm text-orange-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-300 bg-red-50 p-3.5 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-stone-800">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                        placeholder="nama@email.com"
                    />
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-stone-800">
                        Kata Sandi
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                        placeholder="Masukkan kata sandi"
                    />
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex min-h-[44px] items-center gap-2 text-sm text-stone-700">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            class="h-4 w-4 rounded border-stone-300 bg-white accent-orange-600"
                        />
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800"
                >
                    Masuk
                </button>
            </form>

            <p class="mt-6 border-t border-stone-200 pt-5 text-center text-sm text-stone-600">
                Belum punya akun pembeli?
                <a href="{{ route('register') }}" class="font-semibold text-orange-700 hover:text-orange-800">
                    Daftar di sini
                </a>
            </p>
        </div>
    </section>
@endsection
