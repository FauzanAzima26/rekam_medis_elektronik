<?php

namespace App\Models;

use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemeriksaan extends Model
{
    use HasUuids;

    protected $fillable = [
        'pendaftaran_id',
        'dokter_id',
        'tanggal_pemeriksaan',
        'keluhan_utama',
        'tekanan_darah',
        'suhu_tubuh',
        'berat_badan',
        'tinggi_badan',
        'diagnosis',
        'tindakan',
        'catatan',
        'biaya_pemeriksaan',
        'biaya_tindakan',
        'biaya_obat',
        'total_tagihan',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'datetime',
        'suhu_tubuh' => 'decimal:1',
        'berat_badan' => 'decimal:2',
        'tinggi_badan' => 'decimal:2',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function resepObats()
    {
        return $this->hasMany(ResepObat::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'pemeriksaan_id');
    }
}
