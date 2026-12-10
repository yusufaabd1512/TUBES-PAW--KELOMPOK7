@extends('layouts.app')

@section('title', 'Transaksi Pengiriman — PT Pelita Abadi Trans')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-900">Transaksi Pengiriman Barang</h2>
        <p class="text-sm text-slate-500">Kelola pencatatan resi, kalkulasi ongkir otomatis, dan pembaruan status pengiriman</p>
    </div>
    <a href="{{ route('pengiriman.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium text-center">
        + Input Pengiriman Baru
    </a>
</div>

<!-- Pencarian, Filter, dan Urutan -->
<form method="GET" action="{{ route('pengiriman.index') }}" class="bg-white p-4 rounded-xl border border-slate-200 mb-5 grid grid-cols-1 md:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Resi / Pelanggan / Penerima..."
           class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        @foreach(['Menunggu Muat', 'Dalam Perjalanan', 'Terkirim', 'Batal'] as $st)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
        @endforeach
    </select>

    <select name="sort" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
        <option value="tanggal_asc" {{ request('sort') === 'tanggal_asc' ? 'selected' : '' }}>Tanggal Terlama</option>
        <option value="biaya_desc" {{ request('sort') === 'biaya_desc' ? 'selected' : '' }}>Biaya Tertinggi</option>
        <option value="biaya_asc" {{ request('sort') === 'biaya_asc' ? 'selected' : '' }}>Biaya Terendah</option>
    </select>

    <div class="flex gap-2">
        <button type="submit" class="flex-1 bg-slate-800 text-white rounded-lg px-4 py-2 text-sm font-medium">Filter</button>
        <a href="{{ route('pengiriman.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-600">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">No. Resi & Tgl</th>
                    <th class="px-4 py-3">Pengirim → Penerima</th>
                    <th class="px-4 py-3">Rute & Armada</th>
                    <th class="px-4 py-3">Berat & Total Biaya</th>
                    <th class="px-4 py-3">Update Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($pengirimen as $item)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-sky-700">{{ $item->no_resi }}</div>
                        <div class="text-xs text-slate-500">{{ $item->tanggal_kirim->format('d M Y') }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $item->pelanggan->nama_pelanggan }}</div>
                        <div class="text-xs text-slate-500">Ke: {{ $item->nama_penerima }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div>{{ $item->tarifRute->kota_asal }} → {{ $item->tarifRute->kota_tujuan }}</div>
                        <div class="text-xs text-slate-500">{{ $item->armada->plat_nomor }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</div>
                        <div class="text-xs text-slate-500">{{ number_format($item->berat_kg, 1) }} kg</div>
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('pengiriman.update-status', $item) }}" method="POST" class="flex items-center gap-1.5">
                            @csrf
                            @method('PATCH')
                            <select name="status_pengiriman" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2 py-1 text-xs font-medium">
                                @foreach(['Menunggu Muat', 'Dalam Perjalanan', 'Terkirim', 'Batal'] as $st)
                                    <option value="{{ $st }}" {{ $item->status_pengiriman === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3 space-x-2">
                        <a href="{{ route('pengiriman.show', $item) }}" class="text-sky-600 hover:underline text-xs font-medium">Detail</a>
                        @if(auth()->user()->isPemilik())
                            <form action="{{ route('pengiriman.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Data transaksi tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-200">{{ $pengirimen->links() }}</div>
</div>
@endsection
