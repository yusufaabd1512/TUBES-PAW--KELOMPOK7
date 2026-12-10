<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tarif_rutes', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rute', 20)->unique();
            $table->string('kota_asal', 100);
            $table->string('kota_tujuan', 100);
            $table->decimal('tarif_per_kg', 12, 2);
            $table->string('estimasi_hari', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_rutes');
    }
};
