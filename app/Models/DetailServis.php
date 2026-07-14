<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailServis extends Model
{
    use HasFactory;

    protected $table = 'detail_servis';

    protected $fillable = [
        'servis_id',
        'nama_jasa',
        'harga',
        'qty',
        'subtotal',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Relasi ke transaksi servis.
     */
    public function servis()
    {
        return $this->belongsTo(Servis::class);
    }

    /**
     * Accessor Format Harga.
     */
    public function getHargaRupiahAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Accessor Format Subtotal.
     */
    public function getSubtotalRupiahAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}