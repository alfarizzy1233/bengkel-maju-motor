<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Servis extends Model
{
    use HasFactory;

    protected $table = 'servis';

    protected $fillable = [
        'kode_servis',
        'pelanggan_id',
        'kendaraan_id',
        'mekanik_id',
        'tanggal_servis',
        'keluhan',
        'diagnosa',
        'total_jasa',
        'total_sparepart',
        'grand_total',
        'status',
    ];

    protected $casts = [
        'tanggal_servis' => 'date',
        'total_jasa' => 'decimal:2',
        'total_sparepart' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /**
     * Relasi ke pelanggan.
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /**
     * Relasi ke kendaraan.
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    /**
     * Relasi ke mekanik.
     */
    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class);
    }

    /**
     * Relasi ke detail jasa.
     */
    public function detailServis()
    {
        return $this->hasMany(DetailServis::class);
    }

    /**
     * Relasi ke detail sparepart.
     */
    public function detailSpareparts()
    {
        return $this->hasMany(DetailSparepart::class);
    }

    /**
     * Relasi ke pembayaran.
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}