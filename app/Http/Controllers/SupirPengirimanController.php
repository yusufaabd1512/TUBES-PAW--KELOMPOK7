<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Pengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupirPengirimanController extends Controller
{

    private function armadaSaya(): Armada
    {
        $armada = auth()->user()->armada;

        abort_if(
            !$armada,
            403,
            'Akun Anda belum terhubung ke armada. Hubungi staf operasional.'
        );

        return $armada;
    }

    private function pastikanMilikSaya(Pengiriman $pengiriman): void
    {
        abort_unless(
            $pengiriman->armada_id === $this->armadaSaya()->id,
            403,
            'Resi ini bukan bagian dari tugas armada Anda.'
        );
    }

    public function index(Request $request)
    {
        $armada = $this->armadaSaya();
        $tab = $request->query('tab', 'aktif');

        $query = Pengiriman::with(['pelanggan', 'tarifRute'])
            ->where('armada_id', $armada->id);

        if ($tab === 'aktif') {
            $query->whereIn('status_pengiriman', ['Menunggu Muat', 'Dalam Perjalanan']);
        } elseif ($tab === 'terkirim') {
            $query->where('status_pengiriman', 'Terkirim');
        }

        $pengirimen = $query->orderBy('tanggal_kirim', 'asc')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'belum_jalan' => Pengiriman::where('armada_id', $armada->id)
                ->where('status_pengiriman', 'Menunggu Muat')->count(),
            'jalan' => Pengiriman::where('armada_id', $armada->id)
                ->where('status_pengiriman', 'Dalam Perjalanan')->count(),
            'terkirim' => Pengiriman::where('armada_id', $armada->id)
                ->where('status_pengiriman', 'Terkirim')->count(),
        ];

        return view('supir.tugas.index', compact('armada', 'pengirimen', 'tab', 'ringkasan'));
    }


    public function show(Pengiriman $pengiriman)
    {
        $this->pastikanMilikSaya($pengiriman);

        $pengiriman->load(['pelanggan', 'tarifRute', 'armada']);

        return view('supir.tugas.show', compact('pengiriman'));
    }

    public function mulai(Request $request, Pengiriman $pengiriman)
    {
        $this->pastikanMilikSaya($pengiriman);

        if ($pengiriman->status_pengiriman !== 'Menunggu Muat') {
            return back()->with('error', "Resi {$pengiriman->no_resi} tidak dalam status Menunggu Muat.");
        }

        $request->validate([
            'sop_cek_fisik' => ['accepted'],
            'sop_penataan_muatan' => ['accepted'],
        ], [
            'sop_cek_fisik.accepted' => 'Checklist pengecekan fisik armada & barang wajib dicentang.',
            'sop_penataan_muatan.accepted' => 'Checklist penataan keamanan muatan wajib dicentang.',
        ]);

        $this->ubahStatus($pengiriman, 'Dalam Perjalanan', [
            'sop_cek_fisik' => true,
            'sop_penataan_muatan' => true,
        ]);

        return back()->with('success', "Perjalanan resi {$pengiriman->no_resi} dimulai.");
    }

    public function selesai(Pengiriman $pengiriman)
    {
        $this->pastikanMilikSaya($pengiriman);

        if ($pengiriman->status_pengiriman !== 'Dalam Perjalanan') {
            return back()->with('error', "Resi {$pengiriman->no_resi} belum dalam perjalanan.");
        }

        $this->ubahStatus($pengiriman, 'Terkirim');

        return back()->with('success', "Resi {$pengiriman->no_resi} ditandai Terkirim. Beban armada sudah dibebaskan.");
    }


    private function ubahStatus(Pengiriman $pengiriman, string $statusBaru, array $atributTambahan = []): void
    {
        $statusLama = $pengiriman->status_pengiriman;

        DB::transaction(function () use ($pengiriman, $statusLama, $statusBaru, $atributTambahan) {
            $pengiriman->update(array_merge($atributTambahan, [
                'status_pengiriman' => $statusBaru,
            ]));

            $armada = $pengiriman->armada;
            if (!$armada) {
                return;
            }

            if ($statusBaru === 'Dalam Perjalanan') {
                $armada->update(['status_armada' => 'Beroperasi']);
            }

            if ($statusBaru === 'Terkirim' && !in_array($statusLama, ['Terkirim', 'Batal'], true)) {
                $bebanBaru = max(0, $armada->beban_saat_ini_kg - (int) ceil($pengiriman->berat_kg));

                $armada->update([
                    'beban_saat_ini_kg' => $bebanBaru,
                    'status_armada' => $bebanBaru === 0 ? 'Tersedia' : $armada->status_armada,
                ]);
            }
        });
    }
}
