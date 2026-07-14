<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mekanik extends Model
{
    use HasFactory;

    protected $table = 'mekaniks';

    protected $fillable = [
        'nama',
        'keahlian',
        'telepon',
        'alamat',
    ];

    /**
     * Relasi ke transaksi servis.
     * Satu mekanik dapat menangani banyak transaksi servis.
     */
    public function servis()
    {
        return $this->hasMany(Servis::class);
    }

    /**
     * Accessor nama lengkap mekanik.
     */
    public function getNamaLengkapAttribute()
    {
        return "{$this->nama} ({$this->keahlian})";
    }

    /**
     * Accessor jumlah servis.
     */
    public function getJumlahServisAttribute()
    {
        return $this->servis()->count();
    }

    /**
     * Accessor status mekanik.
     */
    public function getStatusBadgeAttribute()
    {
        $jumlahServis = $this->servis()->whereIn('status', [
            'Menunggu',
            'Diproses'
        ])->count();

        if ($jumlahServis >= 5) {
            return 'danger';
        }

        if ($jumlahServis >= 3) {
            return 'warning';
        }

        return 'success';
    }

    /**
     * Accessor keterangan status.
     */
    public function getStatusAttribute()
    {
        $jumlahServis = $this->servis()->whereIn('status', [
            'Menunggu',
            'Diproses'
        ])->count();

        if ($jumlahServis >= 5) {
            return 'Sibuk';
        }

        if ($jumlahServis >= 3) {
            return 'Sedang';
        }

        return 'Tersedia';
    }
}