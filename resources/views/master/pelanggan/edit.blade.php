@extends('layouts.app')
@section('title', 'Edit Pelanggan')
@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200">
    <h2 class="text-xl font-bold mb-4">Edit Data Pelanggan</h2>
    <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Kode Pelanggan</label>
            <input type="text" name="kode_pelanggan" value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Perusahaan</label>
            <input type="text" name="perusahaan" value="{{ old('perusahaan', $pelanggan->perusahaan) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">No. Telepon</label>
            <input type="text" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="alamat" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>
        <button class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Perbarui</button>
    </form>
</div>
@endsection
