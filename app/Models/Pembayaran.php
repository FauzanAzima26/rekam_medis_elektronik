<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasUuids;

    protected $fillable = [
        'pemeriksaan_id',
        'total_tagihan',
        'jumlah_dibayar',
        'metode_pembayaran',
        'status_pembayaran',
        'tanggal_pembayaran',
        'resepsionis_id',
        'catatan',
    ];

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }
}
