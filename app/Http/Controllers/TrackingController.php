<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $resi = trim((string) $request->query('no_resi', ''));
        $pengiriman = null;

        if ($resi !== '') {
            $pengiriman = Pengiriman::with(['pelanggan', 'tarifRute', 'armada'])
                ->where('no_resi', $resi)
                ->first();
        }

        return view('public.tracking', compact('resi', 'pengiriman'));
    }
}
