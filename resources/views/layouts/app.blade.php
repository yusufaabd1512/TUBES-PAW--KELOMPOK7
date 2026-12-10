<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT Pelita Abadi Trans — Sistem Logistik')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex flex-col md:flex-row">
    <!-- Sidebar Navigasi -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-100 flex-shrink-0">
        <div class="p-5 border-b border-slate-800">
            <div class="text-xs uppercase tracking-wider text-sky-400 font-semibold">Sistem Logistik</div>
            <h1 class="text-lg font-bold mt-0.5">PT Pelita Abadi Trans</h1>
            <div class="mt-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ auth()->user()->isPemilik() ? 'bg-amber-500/20 text-amber-300' : 'bg-sky-500/20 text-sky-300' }}">
                Peran: {{ strtoupper(auth()->user()->role) }}
            </div>
        </div>

        <nav class="p-4 space-y-1 text-sm">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                Dashboard Ringkas
            </a>

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Operasional</div>
            <a href="{{ route('pengiriman.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('pengiriman.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                Transaksi Pengiriman
            </a>

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Data Master</div>
            <a href="{{ route('pelanggan.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('pelanggan.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                Data Pelanggan
            </a>
            <a href="{{ route('tarif.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('tarif.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                Tarif Rute Pengiriman
            </a>
            <a href="{{ route('armada.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('armada.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                Data Armada & Supir
            </a>

            @if(auth()->user()->isPemilik())
                
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Laporan & Export CSV/PDF
                </a>
                <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Kelola Pengguna
                </a>
            @endif

            <div class="pt-3 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Publik</div>
            <a href="{{ route('tracking') }}" target="_blank" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                Halaman Cek Resi ↗
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 mt-auto">
            <div class="text-xs text-slate-400 mb-2">{{ auth()->user()->name }}</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm bg-rose-600/20 text-rose-300 hover:bg-rose-600 hover:text-white transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-5 md:p-8">
        @if(session('success'))
            <div class="mb-5 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
