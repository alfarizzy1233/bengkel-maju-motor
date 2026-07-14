<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'servis_id',
        'tanggal',
        'total_jasa',
        'total_sparepart',
        'grand_total',
        'bayar',
        'kembalian',
        'metode',
        'status',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'datetime',
        'total_bayar' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    /**
     * Relasi ke transaksi servis.
     */
    public function servis()
    {
        return $this->belongsTo(Servis::class);
    }

    /**
     * Accessor Total Bayar.
     */
    public function getTotalBayarRupiahAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }

    /**
     * Accessor Jumlah Bayar.
     */
    public function getJumlahBayarRupiahAttribute()
    {
        return 'Rp ' . number_format($this->jumlah_bayar, 0, ',', '.');
    }

    /**
     * Accessor Kembalian.
     */
    public function getKembalianRupiahAttribute()
    {
        return 'Rp ' . number_format($this->kembalian, 0, ',', '.');
    }

    /**
     * Accessor Badge Status Pembayaran.
     */
    public function getStatusBadgeAttribute()
    {
        return match ($this->status_pembayaran) {

            'Lunas' => 'success',

            'Belum Lunas' => 'danger',

            default => 'secondary',

        };
    }
}