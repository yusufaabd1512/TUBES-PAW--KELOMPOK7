@extends('layouts.supir')

@section('title', 'Tugas Saya — PT Pelita Abadi Trans')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900">Tugas Pengiriman Saya</h2>
    <p class="text-sm text-slate-500">
        Armada <span class="font-medium">{{ $armada->plat_nomor }}</span> ·
        {{ $armada->jenis_kendaraan }} ·
        Sisa kapasitas {{ $armada->sisaKapasitas() }} kg
    </p>
</div>

@if($armada->status_armada === 'Perawatan')
    <div class="mb-5 p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
        Armada Anda sedang berstatus <strong>Perawatan</strong>. Hubungi staf sebelum berangkat.
    </div>
@endif

<!-- Ringkasan -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Belum Jalan</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $ringkasan['belum_jalan'] }} Resi</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Dalam Perjalanan</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ $ringkasan['jalan'] }} Resi</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs font-medium text-slate-500 uppercase">Terkirim</div>
        <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $ringkasan['terkirim'] }} Resi</div>
    </div>
</div>

<!-- Tab Filter -->
<div class="flex gap-2 mb-4">
    @foreach(['aktif' => 'Aktif', 'terkirim' => 'Terkirim', 'semua' => 'Semua'] as $key => $label)
        <a href="{{ route('supir.tugas.index', ['tab' => $key]) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium border {{ $tab === $key ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-300' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">No. Resi &amp; Tgl</th>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">Penerima</th>
                    <th class="px-4 py-3">Muatan</th>
                    <th class="px-4 py-3">Status</th>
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
                        <div class="font-medium">{{ $item->tarifRute->kota_tujuan ?? '-' }}</div>
                        <div class="text-xs text-slate-500">dari {{ $item->tarifRute->kota_asal ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $item->nama_penerima }}</div>
                        <a href="tel:{{ $item->telepon_penerima }}" class="text-xs text-sky-600 hover:underline">
                            {{ $item->telepon_penerima }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <div>{{ number_format($item->berat_kg, 1) }} kg</div>
                        <div class="text-xs text-slate-500">{{ $item->deskripsi_barang }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($item->status_pengiriman === 'Terkirim') bg-emerald-100 text-emerald-800
                            @elseif($item->status_pengiriman === 'Dalam Perjalanan') bg-amber-100 text-amber-800
                            @else bg-slate-100 text-slate-800 @endif">
                            {{ $item->status_pengiriman }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('supir.tugas.show', $item) }}"
                           class="text-sky-600 hover:underline text-xs font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada resi untuk armada Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-200">{{ $pengirimen->links() }}</div>
</div>
@endsection
