<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailSparepart extends Model
{
    use HasFactory;

    protected $table = 'detail_spareparts';

    protected $fillable = [
        'servis_id',
        'sparepart_id',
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
     * Relasi ke master sparepart.
     */
    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }

    /**
     * Accessor format harga.
     */
    public function getHargaRupiahAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Accessor format subtotal.
     */
    public function getSubtotalRupiahAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Accessor nama sparepart.
     */
    public function getNamaSparepartAttribute()
    {
        return $this->sparepart?->nama;
    }
}