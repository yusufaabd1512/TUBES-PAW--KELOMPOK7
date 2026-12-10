@extends('layouts.app')
@section('title', 'Tambah Pelanggan')
@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200">
    <h2 class="text-xl font-bold mb-4">Tambah Data Pelanggan</h2>
    <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Kode Pelanggan</label>
            <input type="text" name="kode_pelanggan" value="{{ old('kode_pelanggan', $kodeOtomatis) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('kode_pelanggan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama PIC / Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('nama_pelanggan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Perusahaan / Toko</label>
            <input type="text" name="perusahaan" value="{{ old('perusahaan') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">No. Telepon / WhatsApp</label>
            <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('no_telepon') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="alamat" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('alamat') }}</textarea>
            @error('alamat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <button class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Simpan</button>
    </form>
</div>
@endsection
