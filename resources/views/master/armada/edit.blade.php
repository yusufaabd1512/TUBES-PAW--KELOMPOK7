@extends('layouts.app')
@section('title', 'Edit Armada')
@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200">
    <h2 class="text-xl font-bold mb-4">Edit Data Armada</h2>
    <form action="{{ route('armada.update', $armada) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Plat Nomor</label>
            <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $armada->plat_nomor) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Jenis Kendaraan</label>
            <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan', $armada->jenis_kendaraan) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Supir</label>
            <input type="text" name="nama_supir" value="{{ old('nama_supir', $armada->nama_supir) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Kapasitas Maksimal (Kg)</label>
            <input type="number" name="kapasitas_max_kg" value="{{ old('kapasitas_max_kg', $armada->kapasitas_max_kg) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Status Armada</label>
            <select name="status_armada" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(['Tersedia', 'Beroperasi', 'Perawatan'] as $st)
                    <option value="{{ $st }}" {{ $armada->status_armada === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <button class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Perbarui</button>
    </form>
</div>
@endsection
