<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — PATRANS CARGO</title>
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
    <style>
        .patrans-watermark { position: relative; z-index: 1; }
        .patrans-watermark::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: url("{{ asset('images/logo-patrans.png') }}");
            background-repeat: no-repeat;
            background-position: right 10% center;
            background-size: 360px auto;
            opacity: 0.04;
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body class="bg-[#F4F5F8] text-slate-900 font-sans antialiased min-h-screen flex flex-col lg:flex-row">

    <!-- Panel Kiri: Identitas Brand -->
    <section class="hidden lg:flex lg:w-[44%] xl:w-[42%] bg-[#140E2B] text-white flex-col justify-between p-10 xl:p-14 relative overflow-hidden border-r border-white/10">
        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-400"></div>

        <!-- Logo -->
        <div class="flex items-center gap-3.5 relative z-10">
            <img src="{{ asset('images/logo-patrans.png') }}"
                 alt="PATRANS"
                 onerror="this.style.display='none'"
                 class="w-11 h-11 rounded-lg bg-white p-1.5 object-contain shadow">
            <div>
                <div class="text-base font-extrabold tracking-tight text-white leading-none">PATRANS CARGO</div>
                <div class="text-[11px] font-semibold tracking-widest text-amber-400 uppercase mt-1">PT Pelita Abadi Trans</div>
            </div>
        </div>

        <!-- Copy Utama -->
        <div class="relative z-10 my-auto py-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-white/[0.06] border border-white/10 text-[11px] font-mono uppercase tracking-wider text-amber-400 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                Sistem Informasi Logistik
            </div>
            <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight leading-tight text-white">
                Manajemen Pengiriman & Armada Terintegrasi.
            </h1>
            <p class="mt-4 text-sm text-slate-400 leading-relaxed max-w-md">
                Kelola pencatatan resi, penugasan supir, pemantauan rute, hingga laporan operasional PT Pelita Abadi Trans dalam satu sistem terpusat.
            </p>

            <!-- Akses Role -->
            <div class="mt-8 pt-6 border-t border-white/10 grid grid-cols-2 gap-3 text-xs text-slate-300">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>Pemilik & Eksekutif</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>Staf Admin Operasional</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>Supir Armada</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>Lacak Resi Pelanggan</span>
                </div>
            </div>
        </div>

        <!-- Footer Kiri -->
        <div class="relative z-10 text-xs text-slate-500 font-mono">
            &copy; {{ date('Y') }} PT Pelita Abadi Trans
        </div>
    </section>

    <!-- Panel Kanan: Form Login -->
    <section class="flex-1 flex flex-col justify-center items-center p-5 sm:p-8 patrans-watermark">
        <!-- Brand Header (Hanya muncul di HP/Tablet) -->
        <div class="lg:hidden flex items-center gap-3 mb-6">
            <img src="{{ asset('images/logo-patrans.png') }}"
                 alt="PATRANS"
                 onerror="this.style.display='none'"
                 class="w-10 h-10 rounded-lg bg-white p-1 object-contain border border-slate-200">
            <div>
                <div class="text-sm font-extrabold text-[#140E2B] leading-none">PATRANS CARGO</div>
                <div class="text-[10px] font-semibold tracking-widest text-amber-600 uppercase mt-1">PT Pelita Abadi Trans</div>
            </div>
        </div>

        <div class="w-full max-w-md bg-white/95 rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Masuk ke Sistem</h2>
                <p class="text-xs text-slate-500 mt-1">Gunakan akun Pemilik, Staf Operasional, atau Supir yang terdaftar.</p>
            </div>

            <!-- Notifikasi Flash / Error -->
            @if(session('success'))
                <div class="mb-4 px-3.5 py-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-3.5 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-3.5 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ url('/login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="pemilik@pelitaabadi.co.id"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#241754] focus:ring-2 focus:ring-[#241754]/15 transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 pr-10 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#241754] focus:ring-2 focus:ring-[#241754]/15 transition">
                        <button type="button" onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-medium">
                            <span id="toggleText">Lihat</span>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg bg-[#241754] hover:bg-[#140E2B] text-white text-sm font-semibold shadow-sm transition">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Box Akun Demo (Klik untuk Auto-Fill) -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2.5">
                    Akun Demo (Klik untuk isi otomatis)
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <button type="button" onclick="fillDemo('pemilik@pelitaabadi.co.id', 'password123')"
                            class="text-left p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 transition">
                        <div class="text-[11px] font-bold text-[#241754]">Pemilik</div>
                        <div class="text-[11px] font-mono text-slate-500 truncate">pemilik@pelitaabadi.co.id</div>
                    </button>
                    <button type="button" onclick="fillDemo('staf@pelitaabadi.co.id', 'password123')"
                            class="text-left p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 transition">
                        <div class="text-[11px] font-bold text-[#241754]">Staf Admin</div>
                        <div class="text-[11px] font-mono text-slate-500 truncate">staf@pelitaabadi.co.id</div>
                    </button>
                </div>
            </div>

            <!-- Kembali ke Halaman Tracking -->
            <div class="mt-5 text-center">
                <a href="{{ route('tracking') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#241754] hover:text-amber-600 transition">
                    <span>←</span> Kembali ke Halaman Cek Resi Pelanggan
                </a>
            </div>
        </div>
    </section>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const text = document.getElementById('toggleText');
            if (input.type === 'password') {
                input.type = 'text';
                text.textContent = 'Tutup';
            } else {
                input.type = 'password';
                text.textContent = 'Lihat';
            }
        }

        function fillDemo(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }
    </script>
</body>
</html>