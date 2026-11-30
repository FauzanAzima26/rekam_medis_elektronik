<?php

namespace App\Models;

use App\Models\Pemeriksaan;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ResepObat extends Model
{
    use HasUuids;

    protected $fillable = [
        'pemeriksaan_id',
        'nama_obat',
        'dosis',
        'jumlah',
        'aturan_pakai',
        'catatan',
    ];

    public function pemeriksaan()
    {
        return $this->belongsTo(Pemeriksaan::class);
    }
}