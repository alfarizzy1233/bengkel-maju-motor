<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'email',
    ];

    /**
     * Relasi ke kendaraan.
     * Satu pelanggan dapat memiliki banyak kendaraan.
     */
    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class);
    }

    /**
     * Relasi ke transaksi servis.
     * Satu pelanggan dapat memiliki banyak transaksi servis.
     */
    public function servis()
    {
        return $this->hasMany(Servis::class);
    }
}