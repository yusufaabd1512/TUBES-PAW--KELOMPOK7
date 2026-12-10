@extends('layouts.app')
@section('title', 'Data Master Tarif Rute')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Data Master Tarif Rute</h2>
        <p class="text-sm text-slate-500">Acuan tarif ongkos kirim per kilogram antar kota</p>
    </div>
    @if(auth()->user()->isPemilik() || auth()->user()->isStaf())
        <a href="{{ route('tarif.create') }}" class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Rute</a>
    @endif
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Kota Asal</th>
                <th class="px-4 py-3">Kota Tujuan</th>
                <th class="px-4 py-3">Tarif / Kg</th>
                <th class="px-4 py-3">Estimasi</th>
                @if(auth()->user()->isPemilik()) <th class="px-4 py-3">Aksi</th> @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($tarifs as $t)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $t->kode_rute }}</td>
                <td class="px-4 py-3">{{ $t->kota_asal }}</td>
                <td class="px-4 py-3">{{ $t->kota_tujuan }}</td>
                <td class="px-4 py-3 font-medium">Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}</td>
                <td class="px-4 py-3">{{ $t->estimasi_hari }}</td>
                @if(auth()->user()->isPemilik())
                <td class="px-4 py-3 space-x-2">
                    <a href="{{ route('tarif.edit', $t) }}" class="text-amber-600 hover:underline text-xs font-medium">Edit</a>
                    <form action="{{ route('tarif.destroy', $t) }}" method="POST" class="inline" onsubmit="return confirm('Hapus rute?')">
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
