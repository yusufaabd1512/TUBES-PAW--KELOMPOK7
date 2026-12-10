<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengirimen', function (Blueprint $table) {
            $table->id();
            $table->string('no_resi', 30)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('restrict');
            $table->foreignId('tarif_rute_id')->constrained('tarif_rutes')->onDelete('restrict');
            $table->foreignId('armada_id')->constrained('armadas')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('nama_penerima', 120);
            $table->string('telepon_penerima', 20);
            $table->text('alamat_tujuan');
            $table->string('deskripsi_barang', 150);
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('biaya_tambahan', 12, 2)->default(0);
            $table->decimal('total_biaya', 14, 2);
            $table->boolean('sop_cek_fisik')->default(true);
            $table->boolean('sop_penataan_muatan')->default(true);
            $table->enum('status_pengiriman', ['Menunggu Muat', 'Dalam Perjalanan', 'Terkirim', 'Batal'])->default('Menunggu Muat');
            $table->date('tanggal_kirim');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengirimen');
    }
};
