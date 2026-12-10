<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TarifRute extends Model
{
    protected $fillable = [
        'kode_rute',
        'kota_asal',
        'kota_tujuan',
        'tarif_per_kg',
        'estimasi_hari',
    ];

    public function pengirimen(): HasMany
    {
        return $this->hasMany(Pengiriman::class);
    }
}
