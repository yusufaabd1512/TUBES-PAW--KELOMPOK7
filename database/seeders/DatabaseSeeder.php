<?php

namespace Database\Seeders;

use App\Models\Armada;
use App\Models\Pelanggan;
use App\Models\Pengiriman;
use App\Models\TarifRute;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo Pemilik & Staf
        $pemilik = User::create([
            'name' => 'Hendra Wijaya (Pemilik)',
            'email' => 'pemilik@pelitaabadi.co.id',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
            'no_hp' => '081288990011',
        ]);

        $staf = User::create([
            'name' => 'Rina Oktaviani (Staf Admin)',
            'email' => 'staf@pelitaabadi.co.id',
            'password' => Hash::make('password123'),
            'role' => 'staf',
            'no_hp' => '081377665544',
        ]);

        // 2. Data Master Pelanggan
        $p1 = Pelanggan::create([
            'kode_pelanggan' => 'PLG-0001',
            'nama_pelanggan' => 'Budi Santoso',
            'perusahaan' => 'CV Sumber Makmur Elektronik',
            'no_telepon' => '081211223344',
            'alamat' => 'Jl. Daan Mogot Km 12, Jakarta Barat',
        ]);

        $p2 = Pelanggan::create([
            'kode_pelanggan' => 'PLG-0002',
            'nama_pelanggan' => 'Siti Aminah',
            'perusahaan' => 'Toko Tekstil Nusantara',
            'no_telepon' => '081399887766',
            'alamat' => 'Jl. Tanah Abang Blok B, Jakarta Pusat',
        ]);

        $p3 = Pelanggan::create([
            'kode_pelanggan' => 'PLG-0003',
            'nama_pelanggan' => 'Andi Pratama',
            'perusahaan' => 'PT Mitra Sparepart Abadi',
            'no_telepon' => '085712345678',
            'alamat' => 'Kawasan Industri Pulogadung, Jakarta Timur',
        ]);

        // 3. Data Master Tarif Rute
        $r1 = TarifRute::create([
            'kode_rute' => 'RUTE-001',
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Bandung',
            'tarif_per_kg' => 3500,
            'estimasi_hari' => '1–2 Hari',
        ]);

        $r2 = TarifRute::create([
            'kode_rute' => 'RUTE-002',
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Semarang',
            'tarif_per_kg' => 5500,
            'estimasi_hari' => '2–3 Hari',
        ]);

        $r3 = TarifRute::create([
            'kode_rute' => 'RUTE-003',
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Surabaya',
            'tarif_per_kg' => 7500,
            'estimasi_hari' => '3–4 Hari',
        ]);

        // 4. Data Master Armada
        $a1 = Armada::create([
            'plat_nomor' => 'B 9124 UXT',
            'jenis_kendaraan' => 'Colt Diesel Engkel (CDE)',
            'nama_supir' => 'Slamet Riyadi',
            'kapasitas_max_kg' => 2500,
            'beban_saat_ini_kg' => 350,
            'status_armada' => 'Beroperasi',
        ]);

        $a2 = Armada::create([
            'plat_nomor' => 'B 9841 KLA',
            'jenis_kendaraan' => 'Grand Max Blind Van',
            'nama_supir' => 'Dedi Kurniawan',
            'kapasitas_max_kg' => 1000,
            'beban_saat_ini_kg' => 0,
            'status_armada' => 'Tersedia',
        ]);

        $a3 = Armada::create([
            'plat_nomor' => 'B 9302 TXP',
            'jenis_kendaraan' => 'Fuso Box Sedang',
            'nama_supir' => 'Ahmad Fauzi',
            'kapasitas_max_kg' => 5000,
            'beban_saat_ini_kg' => 0,
            'status_armada' => 'Tersedia',
        ]);

        // 5. Data Transaksi Pengiriman Awal
        Pengiriman::create([
            'no_resi' => 'PAT-20261201-0001',
            'pelanggan_id' => $p1->id,
            'tarif_rute_id' => $r1->id,
            'armada_id' => $a1->id,
            'user_id' => $staf->id,
            'nama_penerima' => 'Toko Jaya Elektronik Bandung',
            'telepon_penerima' => '082233445566',
            'alamat_tujuan' => 'Jl. Soekarno Hatta No. 210, Bandung',
            'deskripsi_barang' => '15 Koli Perangkat Audio & Kabel',
            'berat_kg' => 350,
            'biaya_tambahan' => 50000,
            'total_biaya' => (350 * 3500) + 50000,
            'sop_cek_fisik' => true,
            'sop_penataan_muatan' => true,
            'status_pengiriman' => 'Dalam Perjalanan',
            'tanggal_kirim' => now()->toDateString(),
        ]);

        Pengiriman::create([
            'no_resi' => 'PAT-20261201-0002',
            'pelanggan_id' => $p2->id,
            'tarif_rute_id' => $r3->id,
            'armada_id' => $a3->id,
            'user_id' => $pemilik->id,
            'nama_penerima' => 'UD Maju Tekstil Surabaya',
            'telepon_penerima' => '081987654321',
            'alamat_tujuan' => 'Jl. Tunjungan No. 88, Surabaya',
            'deskripsi_barang' => '25 Bal Kain Katun Premium',
            'berat_kg' => 600,
            'biaya_tambahan' => 100000,
            'total_biaya' => (600 * 7500) + 100000,
            'sop_cek_fisik' => true,
            'sop_penataan_muatan' => true,
            'status_pengiriman' => 'Terkirim',
            'tanggal_kirim' => now()->subDays(2)->toDateString(),
        ]);
        
        // 6. Akun Demo Supir (terikat ke armada B 9124 UXT)
        $supir = User::create([
            'name' => 'Slamet Riyadi (Supir)',
            'email' => 'supir@pelitaabadi.co.id',
            'password' => Hash::make('password123'),
            'role' => 'supir',
            'no_hp' => '081255443322',
        ]);

        // Ikat armada ke akun supir
        $a1->update(['user_id' => $supir->id]);
    }
}
