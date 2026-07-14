<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    use HasFactory;

    protected $table = 'spareparts';

    protected $fillable = [
        'kode',
        'nama',
        'harga',
        'stok',
        'satuan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    /**
     * Relasi ke detail sparepart.
     * Satu sparepart dapat digunakan pada banyak transaksi servis.
     */
    public function detailSpareparts()
    {
        return $this->hasMany(DetailSparepart::class);
    }

    /**
     * Accessor format harga rupiah.
     */
    public function getHargaRupiahAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Accessor status stok.
     */
    public function getStatusStokAttribute()
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }

        if ($this->stok <= 5) {
            return 'Kritis';
        }

        if ($this->stok <= 10) {
            return 'Menipis';
        }

        return 'Aman';
    }

    /**
     * Accessor badge bootstrap.
     */
    public function getBadgeStokAttribute()
    {
        if ($this->stok <= 0) {
            return 'dark';
        }

        if ($this->stok <= 5) {
            return 'danger';
        }

        if ($this->stok <= 10) {
            return 'warning';
        }

        return 'success';
    }

    /**
     * Scope pencarian.
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {

            $q->where('kode', 'like', "%{$keyword}%")
              ->orWhere('nama', 'like', "%{$keyword}%");

        });
    }
}