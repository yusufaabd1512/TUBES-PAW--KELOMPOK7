<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    public function index(Request $request)
    {
        $query = Armada::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhere('jenis_kendaraan', 'like', "%{$search}%")
                  ->orWhere('nama_supir', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status_armada', $status);
        }

        $armadas = $query->latest()->paginate(10)->withQueryString();
        return view('master.armada.index', compact('armadas'));
    }

    public function create()
    {
        return view('master.armada.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:20', 'unique:armadas,plat_nomor'],
            'jenis_kendaraan' => ['required', 'string', 'max:80'],
            'nama_supir' => ['required', 'string', 'max:100'],
            'kapasitas_max_kg' => ['required', 'integer', 'min:100'],
            'status_armada' => ['required', 'in:Tersedia,Beroperasi,Perawatan'],
        ]);

        Armada::create($validated);
        return redirect()->route('armada.index')->with('success', 'Data armada berhasil ditambahkan.');
    }

    public function edit(Armada $armada)
    {
        return view('master.armada.edit', compact('armada'));
    }

    public function update(Request $request, Armada $armada)
    {
        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:20', 'unique:armadas,plat_nomor,' . $armada->id],
            'jenis_kendaraan' => ['required', 'string', 'max:80'],
            'nama_supir' => ['required', 'string', 'max:100'],
            'kapasitas_max_kg' => ['required', 'integer', 'min:100'],
            'status_armada' => ['required', 'in:Tersedia,Beroperasi,Perawatan'],
        ]);

        $armada->update($validated);
        return redirect()->route('armada.index')->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Armada $armada)
    {
        if ($armada->pengirimen()->exists()) {
            return back()->with('error', 'Armada tidak dapat dihapus karena memiliki riwayat pengiriman.');
        }

        $armada->delete();
        return redirect()->route('armada.index')->with('success', 'Data armada berhasil dihapus.');
    }
}
