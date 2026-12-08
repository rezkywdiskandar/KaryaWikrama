<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-wikrama.jpg') }}">
    <title>@yield('title', 'KaryaWikrama - Showcase & Pemesanan Karya TEFA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-stone-900 antialiased selection:bg-orange-200 selection:text-stone-950">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-orange-700 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    @include('components.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-stone-50">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-8 px-6 py-12 md:flex-row md:items-center">
            <div class="max-w-md">
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-3 text-stone-900">
                    <img
                        src="{{ asset('images/logo-wikrama.jpg') }}"
                        alt="Logo SMK Wikrama Kota Bogor"
                        width="40"
                        height="40"
                        class="h-10 w-10 rounded-full bg-white object-cover ring-1 ring-stone-200"
                    />
                    <span class="text-lg font-semibold tracking-tight">KaryaWikrama</span>
                </a>
                <p class="mt-3 text-sm leading-relaxed text-stone-600">
                    Etalase digital dan layanan pemesanan karya project Teaching Factory (TEFA) dari tujuh kompetensi keahlian SMK Wikrama.
                </p>
            </div>

            <nav aria-label="Navigasi kaki halaman" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-stone-600">
                <a href="{{ route('home') }}#hero-spatial" class="inline-flex min-h-[44px] items-center transition-colors hover:text-orange-700">Beranda</a>
                <a href="{{ route('home') }}#jurusan" class="inline-flex min-h-[44px] items-center transition-colors hover:text-orange-700">7 Jurusan</a>
                <a href="{{ route('home') }}#karya" class="inline-flex min-h-[44px] items-center transition-colors hover:text-orange-700">Etalase Karya</a>
                @guest
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-orange-700">Masuk</a>
                    <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-orange-700">Daftar Akun</a>
                @else
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.pesanan') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-orange-700">
                        {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Pesanan Saya' }}
                    </a>
                @endguest
            </nav>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
