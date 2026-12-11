<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PATRANS CARGO — PT Pelita Abadi Trans')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .patrans-watermark { position: relative; z-index: 1; }
        .patrans-watermark::before {
            content: "";
            position: fixed;
            inset: 0;
            top: 4rem;
            background-image: url("{{ asset('images/logo-patrans.png') }}");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: 420px auto;
            opacity: 0.045;
            pointer-events: none;
            z-index: -1;
        }
        @media (max-width: 768px) {
            .patrans-watermark::before { background-size: 240px auto; }
        }
    </style>
</head>
<body class="bg-[#F4F5F8] text-slate-900 font-sans antialiased min-h-screen flex flex-col">
@php
    $isMasterActive = request()->routeIs('pelanggan.*') || request()->routeIs('tarif.*') || request()->routeIs('armada.*');
    $isManajemenActive = request()->routeIs('laporan.*') || request()->routeIs('users.*');
@endphp

<!-- Top Navigation Bar -->
<header class="sticky top-0 z-40 bg-[#140E2B] text-slate-300 border-b border-white/10 shadow-sm">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <!-- Kiri: Brand Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logo-patrans.png') }}"
                     alt="PATRANS"
                     onerror="this.style.display='none'"
                     class="w-9 h-9 rounded-lg bg-white p-1 object-contain">
                <div>
                    <div class="text-sm font-extrabold tracking-tight text-white leading-none">PATRANS CARGO</div>
                    <div class="text-[10px] font-semibold tracking-widest text-amber-400 uppercase mt-1">PT Pelita Abadi Trans</div>
                </div>
            </a>

            <!-- Tengah: Menu Navigasi Desktop -->
            <nav class="hidden lg:flex items-center gap-1 text-[13px]">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/[0.05] hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard Ringkas
                </a>

                <a href="{{ route('pengiriman.index') }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg transition {{ request()->routeIs('pengiriman.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/[0.05] hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('pengiriman.*') ? 'text-amber-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Transaksi Pengiriman
                </a>

                <!-- Dropdown Data Master -->
                <div class="relative nav-dropdown">
                    <button type="button"
                            class="dropdown-trigger flex items-center gap-1.5 px-3 py-2 rounded-lg transition {{ $isMasterActive ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/[0.05] hover:text-white' }}">
                        <svg class="w-4 h-4 {{ $isMasterActive ? 'text-amber-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                        Data Master
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="dropdown-menu hidden absolute left-0 mt-2 w-56 rounded-xl bg-[#1C143B] border border-white/10 shadow-xl py-1.5 z-50">
                        <a href="{{ route('pelanggan.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs {{ request()->routeIs('pelanggan.*') ? 'bg-white/10 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                            Data Pelanggan
                        </a>
                        <a href="{{ route('tarif.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs {{ request()->routeIs('tarif.*') ? 'bg-white/10 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                            Tarif Rute Pengiriman
                        </a>
                        <a href="{{ route('armada.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs {{ request()->routeIs('armada.*') ? 'bg-white/10 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                            Data Armada & Supir
                        </a>
                    </div>
                </div>

                <!-- Dropdown Manajemen (Khusus Pemilik) -->
                @if(auth()->user()->isPemilik())
                    <div class="relative nav-dropdown">
                        <button type="button"
                                class="dropdown-trigger flex items-center gap-1.5 px-3 py-2 rounded-lg transition {{ $isManajemenActive ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/[0.05] hover:text-white' }}">
                            <svg class="w-4 h-4 {{ $isManajemenActive ? 'text-amber-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Manajemen
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="dropdown-menu hidden absolute left-0 mt-2 w-56 rounded-xl bg-[#1C143B] border border-white/10 shadow-xl py-1.5 z-50">
                            <a href="{{ route('laporan.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs {{ request()->routeIs('laporan.*') ? 'bg-white/10 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                                Laporan & Export CSV/PDF
                            </a>
                            <a href="{{ route('users.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs {{ request()->routeIs('users.*') ? 'bg-white/10 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                                Kelola Pengguna
                            </a>
                        </div>
                    </div>
                @endif

                <a href="{{ route('tracking') }}" target="_blank"
                   class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-slate-300 hover:bg-white/[0.05] hover:text-white transition">
                    Halaman Cek Resi
                    <span class="text-xs text-amber-400">↗</span>
                </a>
            </nav>

            <!-- Kanan: Profil User, Logout & Tombol Mobile -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2.5 pr-3 border-r border-white/10">
                    <div class="text-right">
                        <div class="text-xs font-semibold text-white leading-tight">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] font-mono uppercase text-amber-400">{{ auth()->user()->role }}</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 bg-white/[0.06] hover:bg-rose-600 hover:text-white border border-white/10 transition">
                        Keluar
                    </button>
                </form>

                <!-- Tombol Hamburger Mobile -->
                <button type="button" id="mobileMenuBtn"
                        class="lg:hidden p-2 rounded-lg text-slate-300 hover:bg-white/10 hover:text-white focus:outline-none">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Drawer Mobile / Tablet -->
    <div id="mobileMenu" class="hidden lg:hidden border-t border-white/10 bg-[#140E2B] px-4 pt-3 pb-5 space-y-1 text-xs">
        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Dashboard Ringkas</a>

        <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">Operasional</div>
        <a href="{{ route('pengiriman.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('pengiriman.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Transaksi Pengiriman</a>

        <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">Data Master</div>
        <a href="{{ route('pelanggan.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('pelanggan.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Data Pelanggan</a>
        <a href="{{ route('tarif.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('tarif.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Tarif Rute Pengiriman</a>
        <a href="{{ route('armada.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('armada.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Data Armada & Supir</a>

        @if(auth()->user()->isPemilik())
            <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-amber-400/70">Manajemen</div>
            <a href="{{ route('laporan.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Laporan & Export CSV/PDF</a>
            <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-white/10 text-white font-semibold' : 'text-slate-300' }}">Kelola Pengguna</a>
        @endif

        <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">Publik</div>
        <a href="{{ route('tracking') }}" target="_blank" class="block px-3 py-2 rounded-lg text-slate-300">Halaman Cek Resi ↗</a>

        <div class="pt-3 mt-3 border-t border-white/10 flex items-center justify-between px-3">
            <div>
                <div class="font-semibold text-white">{{ auth()->user()->name }}</div>
                <div class="text-[10px] font-mono text-amber-400 uppercase">{{ auth()->user()->role }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white font-semibold">Keluar</button>
            </form>
        </div>
    </div>
</header>

<!-- Konten Utama -->
<main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 patrans-watermark">
    @if(session('success'))
        <div id="flash-success" class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('flash-success').remove()" class="text-emerald-600 hover:text-emerald-900 text-base leading-none">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div id="flash-error" class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-xs font-medium flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button onclick="document.getElementById('flash-error').remove()" class="text-rose-600 hover:text-rose-900 text-base leading-none">&times;</button>
        </div>
    @endif

    @yield('content')
</main>

<script>
    // Toggle Mobile Menu
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    }

    // Toggle Dropdown Desktop
    document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
        const trigger = dropdown.querySelector('.dropdown-trigger');
        const menu = dropdown.querySelector('.dropdown-menu');
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m !== menu) m.classList.add('hidden');
            });
            menu.classList.toggle('hidden');
        });
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
    });
</script>

@stack('scripts')
</body>
</html>