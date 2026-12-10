@extends('layouts.app')
@section('title', 'Data Master Pelanggan')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Data Master Pelanggan</h2>
        <p class="text-sm text-slate-500">Daftar mitra pengirim rutin PT Pelita Abadi Trans</p>
    </div>
    @if(auth()->user()->isPemilik() || auth()->user()->isStaf())
        <a href="{{ route('pelanggan.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Pelanggan</a>
    @endif
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / perusahaan / kode..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-72">
    <button class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama & Perusahaan</th>
                <th class="px-4 py-3">Telepon</th>
                <th class="px-4 py-3">Alamat</th>
                @if(auth()->user()->isPemilik()) <th class="px-4 py-3">Aksi</th> @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($pelanggans as $p)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $p->kode_pelanggan }}</td>
                <td class="px-4 py-3"><div>{{ $p->nama_pelanggan }}</div><div class="text-xs text-slate-500">{{ $p->perusahaan }}</div></td>
                <td class="px-4 py-3">{{ $p->no_telepon }}</td>
                <td class="px-4 py-3">{{ $p->alamat }}</td>
                @if(auth()->user()->isPemilik())
                <td class="px-4 py-3 space-x-2">
                    <a href="{{ route('pelanggan.edit', $p) }}" class="text-amber-600 hover:underline text-xs font-medium">Edit</a>
                    <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan?')">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 hover:underline text-xs font-medium">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
