@extends('layouts.app')
@section('title', 'Data Master Armada')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Data Master Armada & Supir</h2>
        <p class="text-sm text-slate-500">Monitoring kapasitas muatan dan ketersediaan kendaraan operasional</p>
    </div>
    @if(auth()->user()->isPemilik())
        <a href="{{ route('armada.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Armada</a>
    @endif
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Plat Nomor</th>
                <th class="px-4 py-3">Jenis Kendaraan</th>
                <th class="px-4 py-3">Nama Supir</th>
                <th class="px-4 py-3">Beban / Kapasitas</th>
                <th class="px-4 py-3">Status</th>
                @if(auth()->user()->isPemilik()) <th class="px-4 py-3">Aksi</th> @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($armadas as $a)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $a->plat_nomor }}</td>
                <td class="px-4 py-3">{{ $a->jenis_kendaraan }}</td>
                <td class="px-4 py-3">{{ $a->nama_supir }}</td>
                <td class="px-4 py-3">{{ $a->beban_saat_ini_kg }} / {{ $a->kapasitas_max_kg }} kg</td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $a->status_armada === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $a->status_armada }}
                    </span>
                </td>
                @if(auth()->user()->isPemilik())
                <td class="px-4 py-3 space-x-2">
                    <a href="{{ route('armada.edit', $a) }}" class="text-amber-600 hover:underline text-xs font-medium">Edit</a>
                    <form action="{{ route('armada.destroy', $a) }}" method="POST" class="inline" onsubmit="return confirm('Hapus armada?')">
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
