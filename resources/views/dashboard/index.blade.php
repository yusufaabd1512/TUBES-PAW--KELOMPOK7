@extends('layouts.app')

@section('title', 'Dashboard — PT Pelita Abadi Trans')

@section('content')
@php
    $role = strtolower(auth()->user()->role ?? 'admin');
    $isCustomer = in_array($role, ['customer', 'pelanggan']);
    $isPemilik = $role === 'pemilik';
    $persenSelesai = $totalPengiriman > 0 ? round(($terkirim / $totalPengiriman) * 100) : 0;
@endphp

@if($isCustomer)
    {{-- ==================== TAMPILAN DASHBOARD CUSTOMER ==================== --}}
    <div class="bg-[#140E2B] text-white rounded-xl p-6 md:p-8 border border-white/10 shadow-sm mb-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-400"></div>
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-amber-400 mb-2">
                <span>Portal Pelanggan</span>
                <span>•</span>
                <span>PT Pelita Abadi Trans</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-bold tracking-tight">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-xs md:text-sm text-slate-300 mt-1.5">
                Lacak posisi dan status pengiriman barang Anda secara langsung menggunakan nomor resi PATRANS CARGO.
            </p>

            <form action="{{ route('tracking') }}" method="GET" class="mt-5 flex flex-col sm:flex-row gap-2.5">
                <input type="text" name="resi" required
                       placeholder="Masukkan Nomor Resi (contoh: PAT-20261201-0001)"
                       class="flex-1 px-4 py-2.5 rounded-lg bg-white text-slate-900 font-mono text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-[#140E2B] font-bold text-xs md:text-sm transition shrink-0">
                    Lacak Pengiriman →
                </button>
            </form>
        </div>
    </div>

    <!-- Ledger Bar Ringkasan Customer -->
    <div class="grid grid-cols-1 sm:grid-cols-3 bg-white/95 border border-slate-200 rounded-xl divide-y sm:divide-y-0 sm:divide-x divide-slate-200 mb-6 overflow-hidden">
        <div class="p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dalam Perjalanan</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-extrabold font-mono text-amber-600">{{ number_format($dalamPerjalanan) }}</span>
                <span class="text-xs font-medium text-slate-500">Paket</span>
            </div>
            <div class="mt-1.5 text-xs text-slate-500">Sedang diproses atau menuju tujuan</div>
        </div>

        <div class="p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Selesai Diterima</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-extrabold font-mono text-emerald-600">{{ number_format($terkirim) }}</span>
                <span class="text-xs font-medium text-slate-500">Paket</span>
            </div>
            <div class="mt-1.5 text-xs text-slate-500">Telah sampai di alamat tujuan</div>
        </div>

        <div class="p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Riwayat Pengiriman</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-extrabold font-mono text-slate-900">{{ number_format($totalPengiriman) }}</span>
                <span class="text-xs font-medium text-slate-500">Resi</span>
            </div>
            <div class="mt-1.5 text-xs text-slate-500">Tercatat pada akun Anda</div>
        </div>
    </div>

    <!-- Daftar Pengiriman Customer -->
    <div class="bg-white/95 rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Riwayat Pengiriman Anda</h3>
                <p class="text-xs text-slate-500 mt-0.5">Klik "Lacak" untuk melihat detail status resi</p>
            </div>
            <a href="{{ route('tracking') }}" target="_blank" class="text-xs font-semibold text-[#241754] hover:underline">
                Buka Halaman Cek Resi ↗
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. Resi</th>
                        <th class="px-5 py-3">Rute Pengiriman</th>
                        <th class="px-5 py-3">Total Biaya</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Lacak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksiTerbaru as $trx)
                        @php
                            $noResi = $trx->nomor_resi ?? $trx->no_resi ?? 'PAT-' . $trx->id;
                            $dotColor = match($trx->status_pengiriman) {
                                'Terkirim' => 'bg-emerald-500',
                                'Dalam Perjalanan' => 'bg-blue-600',
                                'Batal' => 'bg-rose-500',
                                default => 'bg-amber-500',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/90 transition">
                            <td class="px-5 py-3.5 font-mono font-semibold text-[#241754]">{{ $noResi }}</td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $trx->tarifRute->kota_asal ?? '-' }} <span class="text-slate-400 mx-1">→</span> {{ $trx->tarifRute->kota_tujuan ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono font-semibold text-slate-900">
                                Rp {{ number_format($trx->total_biaya ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md border border-slate-200 bg-white font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                    {{ $trx->status_pengiriman }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('tracking', ['resi' => $noResi]) }}" target="_blank"
                                   class="inline-block px-3 py-1 rounded bg-[#241754] hover:bg-[#140E2B] text-white font-semibold transition">
                                    Lacak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada data pengiriman untuk akun ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    {{-- ==================== TAMPILAN DASHBOARD PEMILIK & ADMIN ==================== --}}
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-6 border-b border-slate-200/80 mb-6">
        <div>
            <div class="flex items-center gap-2.5 text-xs font-medium text-slate-500 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>PT Pelita Abadi Trans</span>
                <span>•</span>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                {{ $isPemilik ? 'Laporan Kinerja & Ringkasan Eksekutif' : 'Dashboard Operasional Pengiriman' }}
            </h2>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($isPemilik)
                <a href="{{ route('laporan.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold transition">
                    Export Laporan
                </a>
            @endif
            <a href="{{ route('pengiriman.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#241754] hover:bg-[#1A103D] text-white text-xs font-semibold shadow-sm transition">
                + Catat Pengiriman Baru
            </a>
        </div>
    </div>

    <!-- Unified KPI Ledger Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 bg-white/95 border border-slate-200 rounded-xl divide-y sm:divide-y-0 sm:divide-x divide-slate-200 mb-6 overflow-hidden">
        <div class="p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Transaksi</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-extrabold font-mono text-slate-900">{{ number_format($totalPengiriman) }}</span>
                <span class="text-xs font-medium text-slate-500">Resi</span>
            </div>
            <div class="mt-2 text-xs text-slate-500">{{ number_format($totalPelanggan) }} pelanggan terdaftar</div>
        </div>

        <div class="p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sedang Diproses / Jalan</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-extrabold font-mono text-amber-600">{{ number_format($dalamPerjalanan) }}</span>
                <span class="text-xs font-medium text-slate-500">Paket</span>
            </div>
            <div class="mt-2 text-xs text-slate-500">Armada siap: <span class="font-mono font-semibold text-slate-700">{{ $armadaTersedia }}/{{ $totalArmada }}</span> unit</div>
        </div>

        <div class="p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terkirim Selesai</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-extrabold font-mono text-emerald-600">{{ number_format($terkirim) }}</span>
                <span class="text-xs font-medium text-slate-500">Paket</span>
            </div>
            <div class="mt-2 text-xs text-slate-500">Rasio selesai <span class="font-mono font-semibold text-emerald-700">{{ $persenSelesai }}%</span></div>
        </div>

        <div class="p-5 bg-[#191138] text-white relative">
            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-400"></div>
            <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-400">Total Pendapatan</div>
            <div class="mt-2 text-xl font-extrabold font-mono tracking-tight text-white">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-xs text-slate-400">Akumulasi biaya pengiriman aktif</div>
        </div>
    </div>

    <!-- Baris 2: Grafik & Panel Status -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white/95 p-5 rounded-xl border border-slate-200">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">
                        {{ $isPemilik ? 'Pergerakan Pendapatan 7 Hari Terakhir' : 'Volume Pengiriman 7 Hari Terakhir' }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rekap harian berdasarkan tanggal pencatatan resi</p>
                </div>
                <span class="font-mono text-[11px] px-2.5 py-1 rounded bg-slate-100 text-slate-600">7 HARI</span>
            </div>
            <div class="h-56">
                <canvas id="patransChart"></canvas>
            </div>
        </div>

        <div class="bg-white/95 p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
            @if($isPemilik)
                <div>
                    <div class="pb-4 mb-4 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900">Komposisi Status Resi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Distribusi seluruh transaksi tercatat</p>
                    </div>
                    @php
                        $statusList = [
                            ['label' => 'Terkirim', 'count' => $ringkasanStatus['Terkirim'] ?? 0, 'bar' => 'bg-emerald-500'],
                            ['label' => 'Dalam Perjalanan', 'count' => $ringkasanStatus['Dalam Perjalanan'] ?? 0, 'bar' => 'bg-blue-600'],
                            ['label' => 'Menunggu Muat', 'count' => $ringkasanStatus['Menunggu Muat'] ?? 0, 'bar' => 'bg-amber-500'],
                            ['label' => 'Batal', 'count' => $ringkasanStatus['Batal'] ?? 0, 'bar' => 'bg-rose-500'],
                        ];
                    @endphp
                    <div class="space-y-4">
                        @foreach($statusList as $st)
                            @php $pct = $totalPengiriman > 0 ? round(($st['count'] / $totalPengiriman) * 100) : 0; @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="font-medium text-slate-700">{{ $st['label'] }}</span>
                                    <span class="font-mono text-slate-600">{{ $st['count'] }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $st['bar'] }} rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Kesiapan Armada</span>
                    <span class="font-mono font-semibold text-slate-800">{{ $armadaTersedia }} dari {{ $totalArmada }} Tersedia</span>
                </div>
            @else
                <div>
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Manifest Aktif</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Paket dalam proses & perjalanan</p>
                        </div>
                        <a href="{{ route('pengiriman.index') }}" class="text-xs font-semibold text-[#241754] hover:underline">Semua</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($armadaAktif as $aktif)
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-xs font-mono font-semibold text-slate-900 truncate">
                                        {{ $aktif->nomor_resi ?? $aktif->no_resi ?? 'PAT-' . $aktif->id }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 truncate">
                                        {{ $aktif->tarifRute->kota_asal ?? '-' }} → {{ $aktif->tarifRute->kota_tujuan ?? '-' }}
                                    </div>
                                </div>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded border border-slate-200 bg-slate-50 text-slate-700 whitespace-nowrap">
                                    {{ $aktif->status_pengiriman }}
                                </span>
                            </div>
                        @empty
                            <div class="text-xs text-slate-400 text-center py-8">Tidak ada manifest aktif.</div>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Baris 3: Tabel Manifest Pengiriman Terbaru -->
    <div class="bg-white/95 rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900 mr-2">Transaksi Pengiriman Terbaru</h3>
                <button data-filter="all" class="filter-btn px-2.5 py-1 rounded text-xs font-semibold bg-[#241754] text-white">Semua</button>
                <button data-filter="Menunggu Muat" class="filter-btn px-2.5 py-1 rounded text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Menunggu Muat</button>
                <button data-filter="Dalam Perjalanan" class="filter-btn px-2.5 py-1 rounded text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Dalam Perjalanan</button>
                <button data-filter="Terkirim" class="filter-btn px-2.5 py-1 rounded text-xs font-medium bg-slate-100 text-slate-600 hover:bg-slate-200">Terkirim</button>
            </div>
            <a href="{{ route('pengiriman.index') }}" class="text-xs font-semibold text-[#241754] hover:underline">Lihat Semua →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. Resi</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Rute</th>
                        <th class="px-5 py-3">Total Biaya</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksiTerbaru as $trx)
                        <tr class="trx-row hover:bg-slate-50/90 transition" data-status="{{ $trx->status_pengiriman }}">
                            <td class="px-5 py-3.5 font-mono font-semibold text-[#241754]">
                                <a href="{{ route('pengiriman.show', $trx->id) }}" class="hover:underline">
                                    {{ $trx->nomor_resi ?? $trx->no_resi ?? 'PAT-' . $trx->id }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 font-medium text-slate-800">
                                {{ $trx->pelanggan->nama_pelanggan ?? $trx->pelanggan->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                {{ $trx->tarifRute->kota_asal ?? '-' }} <span class="text-slate-400 mx-1">→</span> {{ $trx->tarifRute->kota_tujuan ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono font-semibold text-slate-900">
                                Rp {{ number_format($trx->total_biaya ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                    $dotColor = match($trx->status_pengiriman) {
                                        'Terkirim' => 'bg-emerald-500',
                                        'Dalam Perjalanan' => 'bg-blue-600',
                                        'Batal' => 'bg-rose-500',
                                        default => 'bg-amber-500',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md border border-slate-200 bg-white font-medium text-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                    {{ $trx->status_pengiriman }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('pengiriman.show', $trx->id) }}"
                                   class="inline-block px-2.5 py-1 rounded border border-slate-200 hover:border-[#241754] text-slate-700 hover:text-[#241754] font-semibold transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada transaksi pengiriman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

@push('scripts')
@if(!$isCustomer)
<script>
    const isPemilik = @json($isPemilik);
    const chartEl = document.getElementById('patransChart');
    if (chartEl) {
        new Chart(chartEl, {
            type: isPemilik ? 'bar' : 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: isPemilik ? 'Pendapatan' : 'Transaksi',
                    data: isPemilik ? @json($chartOmzet) : @json($chartPengiriman),
                    backgroundColor: isPemilik ? '#241754' : 'rgba(36, 23, 84, 0.08)',
                    borderColor: '#241754',
                    hoverBackgroundColor: '#D97706',
                    borderWidth: isPemilik ? 0 : 2,
                    borderRadius: isPemilik ? 4 : 0,
                    pointBackgroundColor: '#D97706',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 1.5,
                    pointRadius: 4,
                    fill: !isPemilik,
                    tension: 0.25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                if (isPemilik) return ' Rp ' + Number(ctx.raw).toLocaleString('id-ID');
                                return ' ' + ctx.raw + ' Resi';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { family: 'JetBrains Mono', size: 11 },
                            callback: function(val) {
                                if (isPemilik) return 'Rp ' + (val / 1000) + 'k';
                                return val;
                            }
                        }
                    },
                    x: {
                        border: { display: false },
                        grid: { display: false },
                        ticks: { font: { family: 'JetBrains Mono', size: 11 } }
                    }
                }
            }
        });
    }

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-[#241754]', 'text-white', 'font-semibold');
                b.classList.add('bg-slate-100', 'text-slate-600', 'font-medium');
            });
            btn.classList.add('bg-[#241754]', 'text-white', 'font-semibold');
            btn.classList.remove('bg-slate-100', 'text-slate-600', 'font-medium');

            const filter = btn.dataset.filter;
            document.querySelectorAll('.trx-row').forEach(row => {
                row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
            });
        });
    });
</script>
@endif
@endpush