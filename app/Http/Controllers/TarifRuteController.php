<?php

namespace App\Http\Controllers;

use App\Models\TarifRute;
use Illuminate\Http\Request;

class TarifRuteController extends Controller
{
    public function index(Request $request)
    {
        $query = TarifRute::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_rute', 'like', "%{$search}%")
                  ->orWhere('kota_asal', 'like', "%{$search}%")
                  ->orWhere('kota_tujuan', 'like', "%{$search}%");
            });
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'tarif_asc' => $query->orderBy('tarif_per_kg', 'asc'),
            'tarif_desc' => $query->orderBy('tarif_per_kg', 'desc'),
            default => $query->latest(),
        };

        $tarifs = $query->paginate(10)->withQueryString();
        return view('master.tarif.index', compact('tarifs'));
    }

    public function create()
    {
        $nextNumber = TarifRute::count() + 1;
        $kodeOtomatis = 'RUTE-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        return view('master.tarif.create', compact('kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rute' => ['required', 'string', 'max:20', 'unique:tarif_rutes,kode_rute'],
            'kota_asal' => ['required', 'string', 'max:100'],
            'kota_tujuan' => ['required', 'string', 'max:100'],
            'tarif_per_kg' => ['required', 'numeric', 'min:500'],
            'estimasi_hari' => ['required', 'string', 'max:30'],
        ], [
            'tarif_per_kg.min' => 'Tarif per kg minimal Rp 500.',
        ]);

        TarifRute::create($validated);
        return redirect()->route('tarif.index')->with('success', 'Tarif rute berhasil ditambahkan.');
    }

    public function edit(TarifRute $tarif)
    {
        return view('master.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, TarifRute $tarif)
    {
        $validated = $request->validate([
            'kode_rute' => ['required', 'string', 'max:20', 'unique:tarif_rutes,kode_rute,' . $tarif->id],
            'kota_asal' => ['required', 'string', 'max:100'],
            'kota_tujuan' => ['required', 'string', 'max:100'],
            'tarif_per_kg' => ['required', 'numeric', 'min:500'],
            'estimasi_hari' => ['required', 'string', 'max:30'],
        ]);

        $tarif->update($validated);
        return redirect()->route('tarif.index')->with('success', 'Tarif rute berhasil diperbarui.');
    }

    public function destroy(TarifRute $tarif)
    {
        if ($tarif->pengirimen()->exists()) {
            return back()->with('error', 'Tarif rute tidak dapat dihapus karena sedang digunakan pada transaksi.');
        }

        $tarif->delete();
        return redirect()->route('tarif.index')->with('success', 'Tarif rute berhasil dihapus.');
    }
}
