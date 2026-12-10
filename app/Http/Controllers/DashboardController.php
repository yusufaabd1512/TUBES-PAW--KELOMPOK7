<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Pelanggan;
use App\Models\Pengiriman;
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
        $totalPelanggan = Pelanggan::count();

        $transaksiTerbaru = Pengiriman::with(['pelanggan', 'tarifRute', 'armada'])
            ->latest()
            ->take(6)
            ->get();

        $ringkasanStatus = Pengiriman::select('status_pengiriman', DB::raw('count(*) as total'))
            ->groupBy('status_pengiriman')
            ->pluck('total', 'status_pengiriman');

        return view('dashboard.index', compact(
            'totalPengiriman',
            'dalamPerjalanan',
            'terkirim',
            'totalPendapatan',
            'armadaTersedia',
            'totalPelanggan',
            'transaksiTerbaru',
            'ringkasanStatus'
        ));
    }
}
