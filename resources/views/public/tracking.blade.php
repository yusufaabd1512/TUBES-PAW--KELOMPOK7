<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pengiriman — PATRANS CARGO</title>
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
            top: 4rem;
            background-image: url("{{ asset('images/logo-patrans.png') }}");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: 400px auto;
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
    $resiDicari = request('no_resi') ?? request('resi') ?? request('nomor_resi') ?? ($noResi ?? '');
    $hasil = $pengiriman ?? $data ?? null;
@endphp

<!-- Top Navigation Bar -->
<header class="sticky top-0 z-40 bg-[#140E2B] text-white border-b border-white/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('tracking') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo-patrans.png') }}"
                 alt="PATRANS"
                 onerror="this.style.display='none'"
                 class="w-9 h-9 rounded-lg bg-white p-1 object-contain">
            <div>
                <div class="text-sm font-extrabold tracking-tight leading-none">PATRANS CARGO</div>
                <div class="text-[10px] font-semibold tracking-widest text-amber-400 uppercase mt-1">Layanan Pelanggan • PT Pelita Abadi Trans</div>
            </div>
        </a>

        @auth
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 rounded-lg bg-amber-400 hover:bg-amber-300 text-[#140E2B] text-xs font-bold transition">
                Ke Dashboard →
            </a>
        @else
            <a href="{{ route('login') }}"
               class="px-4 py-2 rounded-lg bg-white/10 hover:bg-amber-400 hover:text-[#140E2B] text-white border border-white/15 text-xs font-semibold transition">
                Masuk Sistem
            </a>
        @endauth
    </div>
</header>

<!-- Hero Strip Gelap -->
<section class="bg-[#140E2B] text-white pt-10 pb-20 border-b border-white/10 relative">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-white/[0.06] border border-white/10 text-[11px] font-mono uppercase tracking-wider text-amber-400 mb-3">
            Pelacakan Resi Real-Time
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
            Cek Status Pengiriman Barang
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 mt-2">
            Masukkan nomor resi pengiriman Anda (contoh: <span class="font-mono text-amber-400">PAT-20261201-0001</span>) untuk melihat posisi dan status terbaru.
        </p>
    </div>
</section>

<!-- Konten Utama -->
<main class="flex-1 w-full max-w-3xl mx-auto px-4 sm:px-6 -mt-10 pb-12 patrans-watermark">
    <!-- Kotak Pencarian Resi -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
        <form action="{{ route('tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="no_resi"
                       value="{{ $resiDicari }}"
                       required
                       placeholder="Masukkan No. Resi..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-slate-50 border border-slate-300 font-mono text-sm text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#241754] focus:ring-2 focus:ring-[#241754]/15 transition">
            </div>
            <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-[#241754] hover:bg-[#140E2B] text-white text-sm font-semibold shadow-sm transition shrink-0">
                Lacak Resi
            </button>
        </form>
    </div>

    <!-- Hasil Pelacakan -->
    @if($hasil)
        @php
            $status = $hasil->status_pengiriman ?? 'Menunggu Muat';
            $step = match($status) {
                'Terkirim' => 3,
                'Dalam Perjalanan' => 2,
                'Batal' => 0,
                default => 1,
            };
            $dotColor = match($status) {
                'Terkirim' => 'bg-emerald-500',
                'Dalam Perjalanan' => 'bg-blue-600',
                'Batal' => 'bg-rose-500',
                default => 'bg-amber-500',
            };
        @endphp

        <div class="bg-white/95 rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <!-- Header Resi -->
            <div class="px-5 py-4 bg-slate-50/80 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Nomor Resi</div>
                    <div class="text-lg font-extrabold font-mono text-[#241754]">
                        {{ $hasil->nomor_resi ?? $hasil->no_resi ?? $resiDicari }}
                    </div>
                </div>
                <span class="inline-flex items-center gap-2 self-start sm:self-center px-3 py-1 rounded-md border border-slate-200 bg-white text-xs font-bold text-slate-800">
                    <span class="w-2 h-2 rounded-full {{ $dotColor }}"></span>
                    {{ $status }}
                </span>
            </div>

            <!-- Progress Stepper -->
            @if($step > 0)
                <div class="px-5 py-5 border-b border-slate-100">
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <div class="h-1.5 rounded-full {{ $step >= 1 ? 'bg-[#241754]' : 'bg-slate-200' }}"></div>
                            <div class="mt-2 text-xs font-semibold {{ $step >= 1 ? 'text-slate-900' : 'text-slate-400' }}">1. Menunggu Muat</div>
                        </div>
                        <div>
                            <div class="h-1.5 rounded-full {{ $step >= 2 ? 'bg-[#241754]' : 'bg-slate-200' }}"></div>
                            <div class="mt-2 text-xs font-semibold {{ $step >= 2 ? 'text-slate-900' : 'text-slate-400' }}">2. Dalam Perjalanan</div>
                        </div>
                        <div>
                            <div class="h-1.5 rounded-full {{ $step >= 3 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <div class="mt-2 text-xs font-semibold {{ $step >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">3. Terkirim</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Detail Manifest -->
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Pelanggan / Pengirim</div>
                    <div class="text-sm font-bold text-slate-900 mt-1">
                        {{ $hasil->pelanggan->nama_pelanggan ?? $hasil->pelanggan->nama ?? '-' }}
                    </div>
                </div>

                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Rute Pengiriman</div>
                    <div class="text-sm font-bold text-slate-900 mt-1">
                        {{ $hasil->tarifRute->kota_asal ?? '-' }}
                        <span class="text-slate-400 mx-1">→</span>
                        {{ $hasil->tarifRute->kota_tujuan ?? '-' }}
                    </div>
                </div>

                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Armada Pengangkut</div>
                    <div class="text-sm font-mono font-semibold text-slate-900 mt-1">
                        {{ $hasil->armada->nomor_polisi ?? $hasil->armada->plat_nomor ?? 'Menunggu Penugasan' }}
                    </div>
                </div>

                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-100">
                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Total Biaya Pengiriman</div>
                    <div class="text-sm font-mono font-bold text-[#241754] mt-1">
                        Rp {{ number_format($hasil->total_biaya ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    @elseif(!empty($resiDicari))
        <!-- Jika Resi Tidak Ditemukan -->
        <div class="bg-white/95 rounded-xl border border-rose-200 p-6 text-center">
            <div class="text-sm font-bold text-rose-700">Nomor Resi Tidak Ditemukan</div>
            <p class="text-xs text-slate-500 mt-1">
                Data untuk resi <span class="font-mono font-semibold text-slate-800">{{ $resiDicari }}</span> tidak tersedia. Pastikan penulisan nomor resi sudah benar.
            </p>
        </div>
    @else
        <!-- Panduan Singkat Saat Belum Mencari -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-2">
            <div class="bg-white/90 rounded-xl border border-slate-200 p-4">
                <div class="font-mono text-xs font-bold text-amber-600 mb-1">01</div>
                <div class="text-xs font-bold text-slate-900">Pencatatan & Muat</div>
                <p class="text-[11px] text-slate-500 mt-1">Barang diverifikasi di gudang dan dijadwalkan ke armada tersedia.</p>
            </div>
            <div class="bg-white/90 rounded-xl border border-slate-200 p-4">
                <div class="font-mono text-xs font-bold text-amber-600 mb-1">02</div>
                <div class="text-xs font-bold text-slate-900">Dalam Perjalanan</div>
                <p class="text-[11px] text-slate-500 mt-1">Supir membawa muatan sesuai rute tujuan dan memperbarui status.</p>
            </div>
            <div class="bg-white/90 rounded-xl border border-slate-200 p-4">
                <div class="font-mono text-xs font-bold text-emerald-600 mb-1">03</div>
                <div class="text-xs font-bold text-slate-900">Terkirim Selesai</div>
                <p class="text-[11px] text-slate-500 mt-1">Barang tiba dan diterima oleh pihak penerima di lokasi tujuan.</p>
            </div>
        </div>
    @endif
</main>

<footer class="py-5 border-t border-slate-200/80 text-center text-xs text-slate-500">
    &copy; {{ date('Y') }} PT Pelita Abadi Trans — PATRANS CARGO
</footer>
</body>
</html>