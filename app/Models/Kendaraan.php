<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraans';

    protected $fillable = [
        'pelanggan_id',
        'nomor_polisi',
        'merk',
        'tipe',
        'tahun',
        'warna',
    ];

    /**
     * Relasi ke pelanggan.
     * Satu kendaraan dimiliki oleh satu pelanggan.
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /**
     * Relasi ke transaksi servis.
     * Satu kendaraan dapat memiliki banyak riwayat servis.
     */
    public function servis()
    {
        return $this->hasMany(Servis::class);
    }

    /**
     * Accessor nama kendaraan.
     */
    public function getNamaKendaraanAttribute()
    {
        return "{$this->merk} {$this->tipe}";
    }

    /**
     * Accessor identitas kendaraan.
     */
    public function getIdentitasAttribute()
    {
        return "{$this->plat_nomor} - {$this->merk} {$this->tipe}";
    }
}