<header class="fixed inset-x-0 top-0 z-50 border-b border-stone-200/80 bg-white/85 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6">
        <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-3 text-stone-900">
            <img
                src="{{ asset('images/logo-wikrama.jpg') }}"
                alt="Logo SMK Wikrama Kota Bogor"
                width="36"
                height="36"
                class="h-9 w-9 rounded-full bg-white object-cover ring-1 ring-stone-200"
            />
            <span class="text-base font-semibold tracking-tight sm:text-lg">KaryaWikrama</span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-6 md:flex">
            <a href="{{ route('home') }}#hero-spatial" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
                Beranda
            </a>
            <a href="{{ route('home') }}#jurusan" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
                Jurusan
            </a>
            <a href="{{ route('home') }}#karya" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
                Etalase Karya
            </a>
        </nav>

        <div class="hidden items-center gap-3 md:flex">
            @guest
                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800">
                    Daftar Akun
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.pesanan') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-700 transition-colors hover:border-orange-300 hover:bg-orange-100">
                    {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Pesanan Saya' }}
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-stone-400 hover:text-stone-900">
                        Keluar
                    </button>
                </form>
            @endguest
        </div>

        <button
            id="mobile-menu-toggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="mobile-menu-drawer"
            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700 md:hidden"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu-drawer" class="hidden border-t border-stone-200 bg-white px-4 py-4 md:hidden">
        <nav aria-label="Navigasi seluler" class="flex flex-col gap-1">
            <a href="{{ route('home') }}#hero-spatial" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-stone-700 hover:bg-orange-50 hover:text-orange-700">
                Beranda
            </a>
            <a href="{{ route('home') }}#jurusan" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-stone-700 hover:bg-orange-50 hover:text-orange-700">
                Jurusan
            </a>
            <a href="{{ route('home') }}#karya" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-stone-700 hover:bg-orange-50 hover:text-orange-700">
                Etalase Karya
            </a>
        </nav>
        <div class="mt-4 flex flex-col gap-2 border-t border-stone-200 pt-4">
            @guest
                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 px-4 text-sm font-medium text-stone-700 hover:border-orange-500 hover:text-orange-700">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 text-sm font-semibold text-white hover:bg-orange-800">
                    Daftar Akun
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.pesanan') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 text-sm font-semibold text-white hover:bg-orange-800">
                    {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Pesanan Saya' }}
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg border border-stone-300 px-4 text-sm font-medium text-stone-700 hover:border-stone-400">
                        Keluar
                    </button>
                </form>
            @endguest
        </div>
    </div>
</header>
