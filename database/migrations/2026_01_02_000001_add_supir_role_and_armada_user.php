<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah role 'supir' pada enum users.role
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pemilik', 'staf', 'supir'])->default('staf')->change();
        });

        // 2. Ikat 1 akun supir ke 1 armada
        Schema::table('armadas', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('armadas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pemilik', 'staf'])->default('staf')->change();
        });
    }
};
