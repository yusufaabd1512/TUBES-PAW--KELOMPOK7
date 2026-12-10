@extends('layouts.app')

@section('title', 'Input Pengiriman Baru — PT Pelita Abadi Trans')

@section('content')
<div class="max-w-3xl">
    <h2 class="text-2xl font-bold text-slate-900 mb-1">Input Transaksi Pengiriman Baru</h2>
    <p class="text-sm text-slate-500 mb-6">Ongkos kirim dihitung otomatis berdasarkan rute dan berat muatan.</p>

    <form action="{{ route('pengiriman.store') }}" method="POST" class="bg-white p-6 rounded-xl border border-slate-200 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Resi (Otomatis)</label>
                <input type="text" name="no_resi" value="{{ old('no_resi', $noResi) }}" readonly
                       class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm font-semibold">
                @error('no_resi') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Kirim</label>
                <input type="date" name="tanggal_kirim" value="{{ old('tanggal_kirim', now()->toDateString()) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('tanggal_kirim') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Pelanggan (Pengirim)</label>
                <select name="pelanggan_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $p)
                        <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->kode_pelanggan }} - {{ $p->nama_pelanggan }}
                        </option>
                    @endforeach
                </select>
                @error('pelanggan_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Rute Pengiriman</label>
                <select name="tarif_rute_id" id="tarif_rute_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="" data-tarif="0">-- Pilih Rute --</option>
                    @foreach($tarifs as $t)
                        <option value="{{ $t->id }}" data-tarif="{{ $t->tarif_per_kg }}" {{ old('tarif_rute_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->kota_asal }} → {{ $t->kota_tujuan }} (Rp {{ number_format($t->tarif_per_kg, 0, ',', '.') }}/kg)
                        </option>
                    @endforeach
                </select>
                @error('tarif_rute_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Armada & Supir</label>
                <select name="armada_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Armada --</option>
                    @foreach($armadas as $a)
                        <option value="{{ $a->id }}" {{ old('armada_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->plat_nomor }} (Sisa: {{ $a->sisaKapasitas() }} kg)
                        </option>
                    @endforeach
                </select>
                @error('armada_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Penerima</label>
                <input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('nama_penerima') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">No. Telepon Penerima</label>
                <input type="text" name="telepon_penerima" value="{{ old('telepon_penerima') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('telepon_penerima') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat Lengkap Tujuan</label>
            <textarea name="alamat_tujuan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('alamat_tujuan') }}</textarea>
            @error('alamat_tujuan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi Barang / Koli</label>
                <input type="text" name="deskripsi_barang" value="{{ old('deskripsi_barang') }}" placeholder="Contoh: 10 Dus Elektronik"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('deskripsi_barang') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Berat Muatan (Kg)</label>
                <input type="number" step="0.5" name="berat_kg" id="berat_kg" value="{{ old('berat_kg', 10) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('berat_kg') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Biaya Tambahan / Packing (Rp)</label>
                <input type="number" name="biaya_tambahan" id="biaya_tambahan" value="{{ old('biaya_tambahan', 0) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('biaya_tambahan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Kalkulasi Otomatis Live Preview -->
        <div class="p-4 rounded-xl bg-sky-50 border border-sky-200 flex justify-between items-center">
            <span class="text-sm font-medium text-sky-900">Estimasi Total Ongkos Kirim Otomatis:</span>
            <span id="preview_total" class="text-xl font-bold text-sky-700">Rp 0</span>
        </div>

        <!-- Checklist SOP Keamanan Muatan (JTBD Operasional) -->
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 space-y-2">
            <div class="text-xs font-semibold uppercase tracking-wider text-amber-800">Checklist SOP Keamanan Muatan Wajib</div>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="sop_cek_fisik" value="1" {{ old('sop_cek_fisik') ? 'checked' : '' }}>
                <span>Pengecekan fisik armada & kelengkapan dokumen muatan telah dilakukan.</span>
            </label>
            @error('sop_cek_fisik') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="sop_penataan_muatan" value="1" {{ old('sop_penataan_muatan') ? 'checked' : '' }}>
                <span>Penataan barang di kendaraan telah sesuai standar keamanan (tidak bergeser/rusak).</span>
            </label>
            @error('sop_penataan_muatan') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium">
                Simpan Transaksi Pengiriman
            </button>
            <a href="{{ route('pengiriman.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    function hitungTotal() {
        const ruteSelect = document.getElementById('tarif_rute_id');
        const selectedOption = ruteSelect.options[ruteSelect.selectedIndex];
        const tarifPerKg = parseFloat(selectedOption?.dataset?.tarif || 0);
        const berat = parseFloat(document.getElementById('berat_kg').value || 0);
        const tambahan = parseFloat(document.getElementById('biaya_tambahan').value || 0);
        const total = (tarifPerKg * berat) + tambahan;
        document.getElementById('preview_total').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('tarif_rute_id').addEventListener('change', hitungTotal);
    document.getElementById('berat_kg').addEventListener('input', hitungTotal);
    document.getElementById('biaya_tambahan').addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endsection
