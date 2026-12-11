<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Pelanggan;
use App\Models\Pengiriman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengiriman = Pengiriman::count();
        $dalamPerjalanan = Pengiriman::whereIn('status_pengiriman', ['Menunggu Muat', 'Dalam Perjalanan'])->count();
        $terkirim = Pengiriman::where('status_pengiriman', 'Terkirim')->count();
        $totalPendapatan = Pengiriman::where('status_pengiriman', '!=', 'Batal')->sum('total_biaya');
        $armadaTersedia = Armada::where('status_armada', 'Tersedia')->count();
        $totalArmada = Armada::count();
        $totalPelanggan = Pelanggan::count();

        $transaksiTerbaru = Pengiriman::with(['pelanggan', 'tarifRute', 'armada'])
            ->latest()
            ->take(8)
            ->get();

        $armadaAktif = Pengiriman::with(['armada', 'tarifRute', 'pelanggan'])
            ->whereIn('status_pengiriman', ['Menunggu Muat', 'Dalam Perjalanan'])
            ->latest()
            ->take(4)
            ->get();

        $ringkasanStatus = Pengiriman::select('status_pengiriman', DB::raw('count(*) as total'))
            ->groupBy('status_pengiriman')
            ->pluck('total', 'status_pengiriman');

        // Data grafik tren 7 hari terakhir
        $chartLabels = [];
        $chartPengiriman = [];
        $chartOmzet = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $chartLabels[] = $tanggal->translatedFormat('d M');
            $chartPengiriman[] = Pengiriman::whereDate('created_at', $tanggal)->count();
            $chartOmzet[] = (float) Pengiriman::whereDate('created_at', $tanggal)
                ->where('status_pengiriman', '!=', 'Batal')
                ->sum('total_biaya');
        }

        return view('dashboard.index', compact(
            'totalPengiriman',
            'dalamPerjalanan',
            'terkirim',
            'totalPendapatan',
            'armadaTersedia',
            'totalArmada',
            'totalPelanggan',
            'transaksiTerbaru',
            'armadaAktif',
            'ringkasanStatus',
            'chartLabels',
            'chartPengiriman',
            'chartOmzet'
        ));
    }
}