<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengiriman — PT Pelita Abadi Trans</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; margin: 24px; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .sub { color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .total { margin-top: 14px; font-size: 14px; font-weight: bold; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>
    <h1>LAPORAN TRANSAKSI PENGIRIMAN BARANG</h1>
    <div class="sub">PT Pelita Abadi Trans · Dicetak pada {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No. Resi</th>
                <th>Pelanggan</th>
                <th>Penerima</th>
                <th>Rute</th>
                <th>Berat (Kg)</th>
                <th>Status</th>
                <th>Total Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengirimen as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->tanggal_kirim->format('d/m/Y') }}</td>
                <td>{{ $p->no_resi }}</td>
                <td>{{ $p->pelanggan->nama_pelanggan }}</td>
                <td>{{ $p->nama_penerima }}</td>
                <td>{{ $p->tarifRute->kota_asal }} - {{ $p->tarifRute->kota_tujuan }}</td>
                <td>{{ number_format($p->berat_kg, 1) }}</td>
                <td>{{ $p->status_pengiriman }}</td>
                <td>{{ number_format($p->total_biaya, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">Total Pendapatan (Non-Batal): Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
</body>
</html>
