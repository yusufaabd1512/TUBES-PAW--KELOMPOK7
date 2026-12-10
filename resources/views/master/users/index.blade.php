@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Kelola Pengguna Sistem</h2>
        <p class="text-sm text-slate-500">Pengaturan akun Pemilik dan Staf Operasional</p>
    </div>
    <a href="{{ route('users.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Pengguna</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Peran</th>
                <th class="px-4 py-3">No. HP</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($users as $u)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                <td class="px-4 py-3">{{ $u->email }}</td>
                <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $u->role }}</td>
                <td class="px-4 py-3">{{ $u->no_hp ?? '-' }}</td>
                <td class="px-4 py-3">
                    @if($u->id !== auth()->id())
                    <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 hover:underline text-xs font-medium">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
