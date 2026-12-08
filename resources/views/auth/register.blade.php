@extends('layouts.app')

@section('title', 'Daftar Akun - KaryaWikrama')

@section('content')
    <section class="flex min-h-[calc(100svh-4rem)] items-center justify-center bg-stone-50 px-4 pb-16 pt-28 sm:px-6">
        <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                Registrasi Pembeli
            </p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-stone-900">
                Buat Akun KaryaWikrama
            </h1>
            <p class="mt-2 text-sm text-stone-600">
                Daftarkan akun pembeli untuk langsung memesan produk fisik, file digital, dan layanan jasa TEFA.
            </p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-300 bg-red-50 p-3.5 text-sm text-red-800">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-stone-800">
                        Nama Lengkap
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        value="{{ old('nama') }}"
                        required
                        autocomplete="name"
                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                        placeholder="Nama lengkap Anda"
                    />
                </div>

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
                    <label for="no_hp" class="mb-1.5 block text-sm font-medium text-stone-800">
                        Nomor HP / WhatsApp
                    </label>
                    <input
                        id="no_hp"
                        name="no_hp"
                        type="tel"
                        value="{{ old('no_hp') }}"
                        required
                        autocomplete="tel"
                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                        placeholder="08xxxxxxxxxx"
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
                        autocomplete="new-password"
                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                        placeholder="Minimal 8 karakter"
                    />
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-stone-800">
                        Konfirmasi Kata Sandi
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                        placeholder="Ulangi kata sandi"
                    />
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800"
                >
                    Daftar Akun
                </button>
            </form>

            <p class="mt-6 border-t border-stone-200 pt-5 text-center text-sm text-stone-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-orange-700 hover:text-orange-800">
                    Masuk sekarang
                </a>
            </p>
        </div>
    </section>
@endsection
