@extends('layouts.app')
@section('title', 'Tambah Armada')
@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200">
    <h2 class="text-xl font-bold mb-4">Tambah Data Armada</h2>
    <form action="{{ route('armada.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Plat Nomor</label>
            <input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}" placeholder="B 9123 XYZ" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Jenis Kendaraan</label>
            <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan') }}" placeholder="Colt Diesel Engkel" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Supir</label>
            <input type="text" name="nama_supir" value="{{ old('nama_supir') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Kapasitas Maksimal (Kg)</label>
            <input type="number" name="kapasitas_max_kg" value="{{ old('kapasitas_max_kg', 2000) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Status Armada</label>
            <select name="status_armada" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="Tersedia">Tersedia</option>
                <option value="Beroperasi">Beroperasi</option>
                <option value="Perawatan">Perawatan</option>
            </select>
        </div>
        <button class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Simpan Armada</button>
    </form>
</div>
@endsection
