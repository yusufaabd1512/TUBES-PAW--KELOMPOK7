<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'pengirimen';

    protected $fillable = [
        'no_resi',
        'pelanggan_id',
        'tarif_rute_id',
        'armada_id',
        'user_id',
        'nama_penerima',
        'telepon_penerima',
        'alamat_tujuan',
        'deskripsi_barang',
        'berat_kg',
        'biaya_tambahan',
        'total_biaya',
        'sop_cek_fisik',
        'sop_penataan_muatan',
        'status_pengiriman',
        'tanggal_kirim',
    ];

    protected $casts = [
        'tanggal_kirim' => 'date',
        'sop_cek_fisik' => 'boolean',
        'sop_penataan_muatan' => 'boolean',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function tarifRute(): BelongsTo
    {
        return $this->belongsTo(TarifRute::class);
    }

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
