@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('content')
<div class="max-w-xl bg-white p-6 rounded-xl border border-slate-200">
    <h2 class="text-xl font-bold mb-4">Tambah Akun Pengguna Baru</h2>
    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Peran Hak Akses</label>
            <select name="role" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="staf">Staf Operasional</option>
                <option value="pemilik">Pemilik</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <button class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Simpan Pengguna</button>
    </form>
</div>
@endsection
