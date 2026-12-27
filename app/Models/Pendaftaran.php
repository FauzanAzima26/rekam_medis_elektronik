<?php

namespace App\Models;

use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pendaftaran extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'pasien_id',
        'tanggal_kunjungan',
        'no_antrean',
        'jenis_kunjungan',
        'keluhan',
        'status',
        'deleted_by',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id')
            ->withTrashed();
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class);
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];
}
