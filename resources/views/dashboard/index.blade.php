@extends('layouts.app')

@section('title', 'Dashboard — PT Pelita Abadi Trans')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-900">Dashboard Operasional</h2>
        <p class="text-sm text-slate-500">Ringkasan kinerja pengiriman PT Pelita Abadi Trans</p>
    </div>
    <a href="{{ route('pengiriman.create') }}" class="inline-flex items-center justify-center bg-sky-600 hover:bg-sky-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium">
        + Catat Pengiriman Baru
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Transaksi</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPengiriman }} Resi</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Sedang Diproses / Jalan</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ $dalamPerjalanan }} Paket</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Terkirim Selesai</div>
        <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $terkirim }} Paket</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Pendapatan</div>
        <div class="text-2xl font-bold text-sky-700 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center">
        <h3 class="font-semibold text-slate-900">Transaksi Pengiriman Terbaru</h3>
        <a href="{{ route('pengiriman.index') }}" class="text-sm text-sky-600 hover:underline">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">No. Resi</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Rute</th>
                    <th class="px-4 py-3">Total Biaya</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($transaksiTerbaru as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-sky-700">
                        <a href="{{ route('pengiriman.show', $item) }}">{{ $item->no_resi }}</a>
                    </td>
                    <td class="px-4 py-3">{{ $item->pelanggan->nama_pelanggan }}</td>
                    <td class="px-4 py-3">{{ $item->tarifRute->kota_asal }} → {{ $item->tarifRute->kota_tujuan }}</td>
                    <td class="px-4 py-3 font-medium">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                            {{ $item->status_pengiriman }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data pengiriman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
