@extends('layouts.app')

@section('title', 'Detail Resi ' . $pengiriman->no_resi)

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex justify-between items-start border-b border-slate-200 pb-4 mb-5">
        <div>
            <div class="text-xs text-slate-500 uppercase">Surat Jalan & Resi Pengiriman</div>
            <h2 class="text-2xl font-bold text-slate-900">{{ $pengiriman->no_resi }}</h2>
            <div class="text-xs text-slate-500 mt-1">Dicatat oleh: {{ $pengiriman->user->name }} · {{ $pengiriman->tanggal_kirim->format('d F Y') }}</div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
            {{ $pengiriman->status_pengiriman }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm mb-6">
        <div>
            <div class="text-slate-500">Pengirim</div>
            <div class="font-semibold">{{ $pengiriman->pelanggan->nama_pelanggan }}</div>
            <div class="text-slate-600">{{ $pengiriman->pelanggan->perusahaan }} ({{ $pengiriman->pelanggan->no_telepon }})</div>
        </div>
        <div>
            <div class="text-slate-500">Penerima</div>
            <div class="font-semibold">{{ $pengiriman->nama_penerima }}</div>
            <div class="text-slate-600">{{ $pengiriman->telepon_penerima }} — {{ $pengiriman->alamat_tujuan }}</div>
        </div>
        <div>
            <div class="text-slate-500">Rute & Tarif</div>
            <div class="font-semibold">{{ $pengiriman->tarifRute->kota_asal }} → {{ $pengiriman->tarifRute->kota_tujuan }}</div>
            <div class="text-slate-600">Rp {{ number_format($pengiriman->tarifRute->tarif_per_kg, 0, ',', '.') }}/kg ({{ $pengiriman->tarifRute->estimasi_hari }})</div>
        </div>
        <div>
            <div class="text-slate-500">Armada Bertugas</div>
            <div class="font-semibold">{{ $pengiriman->armada->plat_nomor }} — {{ $pengiriman->armada->jenis_kendaraan }}</div>
            <div class="text-slate-600">Supir: {{ $pengiriman->armada->nama_supir }}</div>
        </div>
    </div>

    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-2 mb-6">
        <div class="flex justify-between"><span>Deskripsi Muatan:</span><span class="font-medium">{{ $pengiriman->deskripsi_barang }}</span></div>
        <div class="flex justify-between"><span>Berat Muatan:</span><span class="font-medium">{{ number_format($pengiriman->berat_kg, 1) }} kg</span></div>
        <div class="flex justify-between"><span>Biaya Tambahan:</span><span class="font-medium">Rp {{ number_format($pengiriman->biaya_tambahan, 0, ',', '.') }}</span></div>
        <div class="flex justify-between text-base font-bold text-sky-700 pt-2 border-t border-slate-200">
            <span>Total Biaya Pengiriman:</span>
            <span>Rp {{ number_format($pengiriman->total_biaya, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('pengiriman.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm">← Kembali</a>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm">Cetak Resi</button>
    </div>
</div>
@endsection
