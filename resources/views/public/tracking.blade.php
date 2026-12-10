<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pengiriman — PT Pelita Abadi Trans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
<header class="bg-slate-900 text-white py-4 px-6">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
        <div>
            <span class="text-xs text-sky-400 uppercase font-semibold">Layanan Pelanggan</span>
            <h1 class="font-bold text-lg">PT Pelita Abadi Trans</h1>
        </div>
        <a href="{{ route('login') }}" class="text-sm bg-sky-600 hover:bg-sky-700 px-4 py-2 rounded-lg font-medium">
            Login
        </a>
    </div>
</header>

<main class="max-w-2xl mx-auto p-6 mt-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Cek Status Pengiriman Barang</h2>
        <p class="text-sm text-slate-500 mt-1">Masukkan nomor resi pengiriman Anda (contoh: <code>PAT-20261201-0001</code>).</p>

        <form action="{{ route('tracking.cek') }}" method="GET" class="mt-5 flex flex-col sm:flex-row gap-3">
            <input type="text" name="no_resi" value="{{ $resi }}" placeholder="Masukkan No. Resi..."
                   class="flex-1 rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium">
                Lacak Resi
            </button>
        </form>

        @if($resi !== '')
            <div class="mt-6 pt-6 border-t border-slate-200">
                @if($pengiriman)
                    <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                        <div>
                            <div class="text-xs text-slate-500">Nomor Resi</div>
                            <div class="text-lg font-bold text-slate-900">{{ $pengiriman->no_resi }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                            {{ $pengiriman->status_pengiriman }}
                        </span>
                    </div>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-slate-50 p-4 rounded-xl">
                        <div>
                            <dt class="text-slate-500">Pengirim</dt>
                            <dd class="font-medium">{{ $pengiriman->pelanggan->nama_pelanggan }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Penerima</dt>
                            <dd class="font-medium">{{ $pengiriman->nama_penerima }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Rute & Estimasi</dt>
                            <dd class="font-medium">{{ $pengiriman->tarifRute->kota_asal }} → {{ $pengiriman->tarifRute->kota_tujuan }} ({{ $pengiriman->tarifRute->estimasi_hari }})</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Armada</dt>
                            <dd class="font-medium">{{ $pengiriman->armada->jenis_kendaraan }} ({{ $pengiriman->armada->plat_nomor }})</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">Barang & Berat</dt>
                            <dd class="font-medium">{{ $pengiriman->deskripsi_barang }} — {{ number_format($pengiriman->berat_kg, 1) }} kg</dd>
                        </div>
                    </dl>
                @else
                    <div class="p-4 rounded-lg bg-amber-50 text-amber-800 text-sm">
                        Nomor resi <strong>{{ $resi }}</strong> tidak ditemukan. Periksa kembali penulisan resi Anda.
                    </div>
                @endif
            </div>
        @endif
    </div>
</main>
</body>
</html>
