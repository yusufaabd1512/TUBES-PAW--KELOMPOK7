<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private function filteredQuery(Request $request)
    {
        $query = Pengiriman::with(['pelanggan', 'tarifRute', 'armada', 'user']);

        if ($dari = $request->query('dari_tanggal')) {
            $query->whereDate('tanggal_kirim', '>=', $dari);
        }

        if ($sampai = $request->query('sampai_tanggal')) {
            $query->whereDate('tanggal_kirim', '<=', $sampai);
        }

        if ($status = $request->query('status')) {
            $query->where('status_pengiriman', $status);
        }

        return $query->orderBy('tanggal_kirim', 'desc');
    }

    public function index(Request $request)
    {
        $pengirimen = $this->filteredQuery($request)->get();
        $totalOmzet = $pengirimen->where('status_pengiriman', '!=', 'Batal')->sum('total_biaya');
        $totalBerat = $pengirimen->where('status_pengiriman', '!=', 'Batal')->sum('berat_kg');

        return view('laporan.index', compact('pengirimen', 'totalOmzet', 'totalBerat'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->get();
        $filename = 'laporan-pengiriman-pelita-abadi-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 agar Excel membaca kolom dengan rapi
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'No Resi',
                'Tanggal Kirim',
                'Pelanggan',
                'Penerima',
                'Rute',
                'Armada',
                'Berat (Kg)',
                'Total Biaya (Rp)',
                'Status',
                'Dicatat Oleh',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->no_resi,
                    $row->tanggal_kirim->format('Y-m-d'),
                    $row->pelanggan->nama_pelanggan ?? '-',
                    $row->nama_penerima,
                    ($row->tarifRute->kota_asal ?? '') . ' - ' . ($row->tarifRute->kota_tujuan ?? ''),
                    $row->armada->plat_nomor ?? '-',
                    $row->berat_kg,
                    $row->total_biaya,
                    $row->status_pengiriman,
                    $row->user->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printPdf(Request $request)
    {
        $pengirimen = $this->filteredQuery($request)->get();
        $totalOmzet = $pengirimen->where('status_pengiriman', '!=', 'Batal')->sum('total_biaya');
        return view('laporan.print', compact('pengirimen', 'totalOmzet'));
    }
}
