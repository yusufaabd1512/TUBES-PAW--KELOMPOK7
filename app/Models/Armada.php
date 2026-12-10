<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Armada extends Model
{
    protected $fillable = [
        'user_id',
        'plat_nomor',
        'jenis_kendaraan',
        'nama_supir',
        'kapasitas_max_kg',
        'beban_saat_ini_kg',
        'status_armada',
    ];

    public function pengirimen(): HasMany
    {
        return $this->hasMany(Pengiriman::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sisaKapasitas(): int
    {
        return max(0, $this->kapasitas_max_kg - $this->beban_saat_ini_kg);
    }
}
