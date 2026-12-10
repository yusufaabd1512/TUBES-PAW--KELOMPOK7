@extends('layouts.supir')

@section('title', 'Resi ' . $pengiriman->no_resi)

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6">

    <div class="flex justify-between items-start border-b border-slate-200 pb-4 mb-5">
        <div>
            <div class="text-xs text-slate-500 uppercase">Surat Jalan &amp; Resi</div>
            <h2 class="text-2xl font-bold text-slate-900">{{ $pengiriman->no_resi }}</h2>
            <div class="text-xs text-slate-500 mt-1">
                Tanggal kirim: {{ $pengiriman->tanggal_kirim->format('d F Y') }}
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold
            @if($pengiriman->status_pengiriman === 'Terkirim') bg-emerald-100 text-emerald-800
            @elseif($pengiriman->status_pengiriman === 'Dalam Perjalanan') bg-amber-100 text-amber-800
            @else bg-slate-100 text-slate-800 @endif">
            {{ $pengiriman->status_pengiriman }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm mb-6">
        <div>
            <div class="text-slate-500">Penerima</div>
            <div class="font-semibold">{{ $pengiriman->nama_penerima }}</div>
            <a href="tel:{{ $pengiriman->telepon_penerima }}" class="text-sky-600 hover:underline">
                {{ $pengiriman->telepon_penerima }}
            </a>
        </div>
        <div>
            <div class="text-slate-500">Armada</div>
            <div class="font-semibold">{{ $pengiriman->armada->plat_nomor }}</div>
            <div class="text-slate-600">{{ $pengiriman->armada->jenis_kendaraan }}</div>
        </div>
        <div class="sm:col-span-2">
            <div class="text-slate-500">Alamat Tujuan</div>
            <div class="font-semibold">{{ $pengiriman->alamat_tujuan }}</div>
        </div>
        <div>
            <div class="text-slate-500">Rute &amp; Estimasi</div>
            <div class="font-semibold">
                {{ $pengiriman->tarifRute->kota_asal }} → {{ $pengiriman->tarifRute->kota_tujuan }}
            </div>
            <div class="text-slate-600">{{ $pengiriman->tarifRute->estimasi_hari }}</div>
        </div>
        <div>
            <div class="text-slate-500">Pengirim</div>
            <div class="font-semibold">{{ $pengiriman->pelanggan->nama_pelanggan }}</div>
            <div class="text-slate-600">{{ $pengiriman->pelanggan->perusahaan ?? '-' }}</div>
        </div>
    </div>

    <!-- Muatan -->
    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm space-y-2 mb-6">
        <div class="flex justify-between">
            <span>Deskripsi Muatan:</span>
            <span class="font-medium">{{ $pengiriman->deskripsi_barang }}</span>
        </div>
        <div class="flex justify-between">
            <span>Berat Muatan:</span>
            <span class="font-medium">{{ number_format($pengiriman->berat_kg, 1) }} kg</span>
        </div>
        <div class="flex justify-between">
            <span>Cek Fisik Armada:</span>
            <span class="font-medium">{{ $pengiriman->sop_cek_fisik ? 'Sudah' : 'Belum' }}</span>
        </div>
        <div class="flex justify-between">
            <span>Penataan Muatan:</span>
            <span class="font-medium">{{ $pengiriman->sop_penataan_muatan ? 'Sudah' : 'Belum' }}</span>
        </div>
    </div>

    <!-- Aksi sesuai status -->
    @if($pengiriman->status_pengiriman === 'Menunggu Muat')
        <form action="{{ route('supir.tugas.mulai', $pengiriman) }}" method="POST"
              class="p-4 rounded-xl bg-amber-50 border border-amber-200 space-y-3">
            @csrf
            <div class="text-xs font-semibold uppercase tracking-wider text-amber-800">
                Checklist SOP sebelum berangkat
            </div>

            <label class="flex items-start gap-2 text-sm text-slate-700">
                <input type="checkbox" name="sop_cek_fisik" value="1" {{ old('sop_cek_fisik') ? 'checked' : '' }} class="mt-0.5">
                <span>Pengecekan fisik armada &amp; kelengkapan dokumen muatan telah dilakukan.</span>
            </label>
            @error('sop_cek_fisik') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

            <label class="flex items-start gap-2 text-sm text-slate-700">
                <input type="checkbox" name="sop_penataan_muatan" value="1" {{ old('sop_penataan_muatan') ? 'checked' : '' }} class="mt-0.5">
                <span>Penataan barang sudah sesuai standar keamanan (tidak bergeser/rusak).</span>
            </label>
            @error('sop_penataan_muatan') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium">
                Mulai Perjalanan
            </button>
        </form>
    @elseif($pengiriman->status_pengiriman === 'Dalam Perjalanan')
        <form action="{{ route('supir.tugas.selesai', $pengiriman) }}" method="POST"
              onsubmit="return confirm('Tandai resi ini sudah diterima penerima?')">
            @csrf
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium">
                Tandai Terkirim
            </button>
        </form>
    @else
        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            Resi ini sudah selesai dikirim. Tidak ada aksi lanjutan.
        </div>
    @endif

    <div class="flex gap-3 mt-6">
        <a href="{{ route('supir.tugas.index') }}"
           class="px-4 py-2 rounded-lg border border-slate-300 text-sm">← Kembali ke Tugas</a>
        <button onclick="window.print()"
                class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm">Cetak Surat Jalan</button>
    </div>
</div>
@endsection
