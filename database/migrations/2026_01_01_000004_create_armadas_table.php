<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('armadas', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor', 20)->unique();
            $table->string('jenis_kendaraan', 80);
            $table->string('nama_supir', 100);
            $table->integer('kapasitas_max_kg');
            $table->integer('beban_saat_ini_kg')->default(0);
            $table->enum('status_armada', ['Tersedia', 'Beroperasi', 'Perawatan'])->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
        {
        Schema::dropIfExists('armadas');
    }
};
