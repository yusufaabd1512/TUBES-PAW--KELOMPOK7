<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Pelanggan;
use App\Models\Pengiriman;
use App\Models\TarifRute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['pelanggan', 'tarifRute', 'armada', 'user']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_resi', 'like', "%{$search}%")
                  ->orWhere('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('deskripsi_barang', 'like', "%{$search}%")
                  ->orWhereHas('pelanggan', fn ($qp) => $qp->where('nama_pelanggan', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status_pengiriman', $status);
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'biaya_desc' => $query->orderBy('total_biaya', 'desc'),
            'biaya_asc' => $query->orderBy('total_biaya', 'asc'),
            'tanggal_asc' => $query->orderBy('tanggal_kirim', 'asc'),
            default => $query->latest(),
        };

        $pengirimen = $query->paginate(10)->withQueryString();
        return view('transaksi.pengiriman.index', compact('pengirimen'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();
        $tarifs = TarifRute::orderBy('kota_asal')->get();
        $armadas = Armada::where('status_armada', '!=', 'Perawatan')->orderBy('plat_nomor')->get();
        $noResi = 'PAT-' . now()->format('Ymd') . '-' . str_pad((string) (Pengiriman::count() + 1), 4, '0', STR_PAD_LEFT);

        return view('transaksi.pengiriman.create', compact('pelanggans', 'tarifs', 'armadas', 'noResi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_resi' => ['required', 'string', 'max:30', 'unique:pengirimen,no_resi'],
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'tarif_rute_id' => ['required', 'exists:tarif_rutes,id'],
            'armada_id' => ['required', 'exists:armadas,id'],
            'nama_penerima' => ['required', 'string', 'max:120'],
            'telepon_penerima' => ['required', 'string', 'max:20'],
            'alamat_tujuan' => ['required', 'string'],
            'deskripsi_barang' => ['required', 'string', 'max:150'],
            'berat_kg' => ['required', 'numeric', 'min:0.5'],
            'biaya_tambahan' => ['nullable', 'numeric', 'min:0'],
            'tanggal_kirim' => ['required', 'date'],
            'sop_cek_fisik' => ['accepted'],
            'sop_penataan_muatan' => ['accepted'],
        ], [
            'sop_cek_fisik.accepted' => 'Checklist SOP pengecekan fisik armada & barang wajib dicentang.',
            'sop_penataan_muatan.accepted' => 'Checklist SOP penataan keamanan muatan wajib dicentang.',
            'berat_kg.min' => 'Berat minimal pengiriman adalah 0.5 kg.',
        ]);

        $tarif = TarifRute::findOrFail($validated['tarif_rute_id']);
        $armada = Armada::findOrFail($validated['armada_id']);

        if (($armada->beban_saat_ini_kg + $validated['berat_kg']) > $armada->kapasitas_max_kg) {
            return back()->withInput()->withErrors([
                'armada_id' => "Kapasitas armada {$armada->plat_nomor} tidak mencukupi (Sisa kapasitas: {$armada->sisaKapasitas()} kg).",
            ]);
        }

        // Perhitungan otomatis di server (mencegah manipulasi input)
        $biayaTambahan = (float) ($validated['biaya_tambahan'] ?? 0);
        $totalBiaya = ($validated['berat_kg'] * $tarif->tarif_per_kg) + $biayaTambahan;

        DB::transaction(function () use ($validated, $armada, $biayaTambahan, $totalBiaya) {
            Pengiriman::create([
                'no_resi' => $validated['no_resi'],
                'pelanggan_id' => $validated['pelanggan_id'],
                'tarif_rute_id' => $validated['tarif_rute_id'],
                'armada_id' => $validated['armada_id'],
                'user_id' => auth()->id(),
                'nama_penerima' => $validated['nama_penerima'],
                'telepon_penerima' => $validated['telepon_penerima'],
                'alamat_tujuan' => $validated['alamat_tujuan'],
                'deskripsi_barang' => $validated['deskripsi_barang'],
                'berat_kg' => $validated['berat_kg'],
                'biaya_tambahan' => $biayaTambahan,
                'total_biaya' => $totalBiaya,
                'sop_cek_fisik' => true,
                'sop_penataan_muatan' => true,
                'status_pengiriman' => 'Menunggu Muat',
                'tanggal_kirim' => $validated['tanggal_kirim'],
            ]);

            // Update otomatis beban terpakai pada armada
            $armada->increment('beban_saat_ini_kg', (int) ceil($validated['berat_kg']));
        });

        return redirect()->route('pengiriman.index')
            ->with('success', "Transaksi pengiriman {$validated['no_resi']} berhasil dicatat. Total biaya: Rp " . number_format($totalBiaya, 0, ',', '.'));
    }

    public function show(Pengiriman $pengiriman)
    {
        $pengiriman->load(['pelanggan', 'tarifRute', 'armada', 'user']);
        return view('transaksi.pengiriman.show', compact('pengiriman'));
    }

    public function updateStatus(Request $request, Pengiriman $pengiriman)
    {
        $validated = $request->validate([
            'status_pengiriman' => ['required', 'in:Menunggu Muat,Dalam Perjalanan,Terkirim,Batal'],
        ]);

        $statusLama = $pengiriman->status_pengiriman;
        $statusBaru = $validated['status_pengiriman'];

        DB::transaction(function () use ($pengiriman, $statusLama, $statusBaru) {
            $pengiriman->update(['status_pengiriman' => $statusBaru]);
            $armada = $pengiriman->armada;

            if ($armada) {
                if ($statusBaru === 'Dalam Perjalanan') {
                    $armada->update(['status_armada' => 'Beroperasi']);
                }

                // Bebaskan beban armada jika barang sudah Terkirim atau Dibatalkan
                if (in_array($statusBaru, ['Terkirim', 'Batal'], true) && !in_array($statusLama, ['Terkirim', 'Batal'], true)) {
                    $bebanBaru = max(0, $armada->beban_saat_ini_kg - (int) ceil($pengiriman->berat_kg));
                    $armada->update([
                        'beban_saat_ini_kg' => $bebanBaru,
                        'status_armada' => $bebanBaru === 0 ? 'Tersedia' : $armada->status_armada,
                    ]);
                }
            }
        });

        return back()->with('success', "Status pengiriman {$pengiriman->no_resi} diperbarui menjadi {$statusBaru}.");
    }

    public function destroy(Pengiriman $pengiriman)
    {
        $pengiriman->delete();
        return redirect()->route('pengiriman.index')->with('success', 'Data transaksi pengiriman berhasil dihapus.');
    }
}
