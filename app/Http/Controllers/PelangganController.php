<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pelanggan', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('perusahaan', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'nama_asc' => $query->orderBy('nama_pelanggan', 'asc'),
            'nama_desc' => $query->orderBy('nama_pelanggan', 'desc'),
            default => $query->latest(),
        };

        $pelanggans = $query->paginate(10)->withQueryString();
        return view('master.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        $nextNumber = Pelanggan::count() + 1;
        $kodeOtomatis = 'PLG-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        return view('master.pelanggan.create', compact('kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:20', 'unique:pelanggans,kode_pelanggan'],
            'nama_pelanggan' => ['required', 'string', 'max:120'],
            'perusahaan' => ['nullable', 'string', 'max:120'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ], [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'kode_pelanggan.unique' => 'Kode pelanggan sudah terdaftar.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        Pelanggan::create($validated);
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('master.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:20', 'unique:pelanggans,kode_pelanggan,' . $pelanggan->id],
            'nama_pelanggan' => ['required', 'string', 'max:120'],
            'perusahaan' => ['nullable', 'string', 'max:120'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ]);

        $pelanggan->update($validated);
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->pengirimen()->exists()) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat pengiriman.');
        }

        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
