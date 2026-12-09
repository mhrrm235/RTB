<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rudi Tirta Broiler — SPK Penjualan Ayam Filet')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col antialiased">
    {{-- Navbar --}}
    <header class="bg-white border-b border-stone-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center font-extrabold text-sm shadow-sm">
                    RTB
                </div>
                <div>
                    <div class="font-bold text-stone-900 leading-tight">Rudi Tirta Broiler</div>
                    <div class="text-[11px] text-amber-700 font-medium">Ayam Filet Segar &bull; SPK AHP-SAW</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-amber-600 font-semibold' : 'text-stone-600 hover:text-amber-600' }}">
                    Beranda
                </a>
                <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*', 'produk.*') ? 'text-amber-600 font-semibold' : 'text-stone-600 hover:text-amber-600' }}">
                    Katalog Produk
                </a>
                <a href="{{ route('rekomendasi.index') }}" class="{{ request()->routeIs('rekomendasi.*') ? 'text-amber-600 font-semibold' : 'text-stone-600 hover:text-amber-600' }}">
                    Rekomendasi SPK (AHP &amp; SAW)
                </a>
                @auth
                    <a href="{{ route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.*') ? 'text-amber-600 font-semibold' : 'text-stone-600 hover:text-amber-600' }}">
                        Pesanan Saya
                    </a>
                @endauth
            </nav>

            <div class="flex items-center gap-3">
                @php
                    $cartCount = array_sum(session('keranjang', []));
                @endphp
                <a href="{{ route('keranjang.index') }}" class="relative inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-amber-50 text-stone-700 hover:text-amber-700 text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Keranjang</span>
                    @if ($cartCount > 0)
                        <span class="px-1.5 py-0.5 text-xs font-bold rounded-full bg-amber-600 text-white">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="/admin" class="px-3 py-1.5 rounded-lg bg-stone-900 text-white text-sm font-medium hover:bg-stone-800">
                            Panel Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-stone-300 text-stone-700 text-sm font-medium hover:bg-stone-100">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-stone-900 text-stone-300 mt-16 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between gap-6 text-sm">
            <div>
                <div class="font-bold text-white text-base">Rudi Tirta Broiler (RTB)</div>
                <p class="text-stone-400 mt-1 max-w-md">
                    Sistem Pendukung Keputusan Penjualan Ayam Filet Berbasis Web Menggunakan Metode Analytic Hierarchy Process (AHP) dan Simple Additive Weighting (SAW).
                </p>
            </div>
            <div class="flex flex-col gap-1 text-stone-400">
                <span class="font-semibold text-white">Layanan Pelanggan</span>
                <span>Melayani Pembelian Ritel &amp; Grosir Ayam Filet Segar</span>
                <span>&copy; {{ date('Y') }} Rudi Tirta Broiler</span>
            </div>
        </div>
    </footer>
</body>
</html>
