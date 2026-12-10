<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Supir — PT Pelita Abadi Trans')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Supir -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-100 flex-shrink-0">
        <div class="p-5 border-b border-slate-800">
            <div class="text-xs uppercase tracking-wider text-sky-400 font-semibold">Portal Supir</div>
            <h1 class="text-lg font-bold mt-0.5">PT Pelita Abadi Trans</h1>
            <div class="mt-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-300">
                SUPIR
            </div>
        </div>

        <nav class="p-4 space-y-1 text-sm">
            <a href="{{ route('supir.tugas.index') }}"
               class="block px-3 py-2 rounded-lg {{ request()->routeIs('supir.tugas.*') ? 'bg-sky-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                Tugas & Resi Saya
            </a>
            <a href="{{ route('tracking') }}" target="_blank"
               class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                Cek Resi Publik ↗
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 mt-auto">
            <div class="text-xs text-slate-400">{{ auth()->user()->name }}</div>
            @if(auth()->user()->armada)
                <div class="text-xs text-slate-500 mb-2">{{ auth()->user()->armada->plat_nomor }}</div>
            @endif
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm bg-rose-600/20 text-rose-300 hover:bg-rose-600 hover:text-white transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten -->
    <main class="flex-1 p-4 md:p-8">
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
