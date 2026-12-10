@extends('layouts.app')
@section('title', 'Edit Tarif Rute')
@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200">
    <h2 class="text-xl font-bold mb-4">Edit Tarif Rute</h2>
    <form action="{{ route('tarif.update', $tarif) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Kode Rute</label>
            <input type="text" name="kode_rute" value="{{ old('kode_rute', $tarif->kode_rute) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kota Asal</label>
                <input type="text" name="kota_asal" value="{{ old('kota_asal', $tarif->kota_asal) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kota Tujuan</label>
                <input type="text" name="kota_tujuan" value="{{ old('kota_tujuan', $tarif->kota_tujuan) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tarif per Kg (Rp)</label>
                <input type="number" name="tarif_per_kg" value="{{ old('tarif_per_kg', $tarif->tarif_per_kg) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Estimasi</label>
                <input type="text" name="estimasi_hari" value="{{ old('estimasi_hari', $tarif->estimasi_hari) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <button class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Perbarui</button>
    </form>
</div>
@endsection
