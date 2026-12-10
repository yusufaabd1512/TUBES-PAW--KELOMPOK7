@extends('layouts.app')
@section('title', 'Laporan Pengiriman & Pendapatan')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-2xl font-bold">Laporan Operasional & Pendapatan</h2>
        <p class="text-sm text-slate-500">Rekapitulasi transaksi pengiriman beserta ekspor CSV dan cetak PDF</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('laporan.csv', request()->query()) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            Export CSV
        </a>
        <a href="{{ route('laporan.pdf', request()->query()) }}" target="_blank" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            Export / Cetak PDF
        </a>
    </div>
</div>

<form method="GET" class="bg-white p-4 rounded-xl border border-slate-200 mb-5 grid grid-cols-1 sm:grid-cols-4 gap-3">
    <div>
        <label class="block text-xs text-slate-500 mb-1">Dari Tanggal</label>
        <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1">Sampai Tanggal</label>
        <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1">Status Pengiriman</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach(['Menunggu Muat', 'Dalam Perjalanan', 'Terkirim', 'Batal'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end gap-2">
        <button class="flex-1 bg-slate-800 text-white py-2 rounded-lg text-sm font-medium">Tampilkan</button>
        <a href="{{ route('laporan.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm">Reset</a>
    </div>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
    <div class="bg-white p-4 rounded-xl border border-slate-200">
        <div class="text-xs text-slate-500">Total Tonase / Berat Terangkut</div>
        <div class="text-xl font-bold text-slate-900">{{ number_format($totalBerat, 1) }} Kg</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200">
        <div class="text-xs text-slate-500">Total Omzet Pengiriman (Non-Batal)</div>
        <div class="text-xl font-bold text-emerald-700">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">No. Resi</th>
                <th class="px-4 py-3">Pelanggan</th>
                <th class="px-4 py-3">Rute</th>
                <th class="px-4 py-3">Berat</th>
                <th class="px-4 py-3">Total Biaya</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($pengirimen as $p)
            <tr>
                <td class="px-4 py-3">{{ $p->tanggal_kirim->format('d/m/Y') }}</td>
                <td class="px-4 py-3 font-medium">{{ $p->no_resi }}</td>
                <td class="px-4 py-3">{{ $p->pelanggan->nama_pelanggan }}</td>
                <td class="px-4 py-3">{{ $p->tarifRute->kota_asal }} - {{ $p->tarifRute->kota_tujuan }}</td>
                <td class="px-4 py-3">{{ number_format($p->berat_kg, 1) }} kg</td>
                <td class="px-4 py-3 font-semibold">Rp {{ number_format($p->total_biaya, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ $p->status_pengiriman }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Tidak ada data pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
