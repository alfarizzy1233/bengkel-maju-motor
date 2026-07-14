<?php

namespace App\Http\Controllers;

use App\Http\Requests\PembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Servis;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /**
     * Menyimpan pembayaran transaksi servis.
     */
    public function store(
        PembayaranRequest $request,
        Servis $servis
    ) {
        if ($servis->pembayaran) {
            return redirect()
                ->route('servis.transaction', $servis)
                ->with('error', 'Transaksi ini sudah dibayar.');
        }

        $data = $request->validated();

        if ($data['jumlah_bayar'] < $servis->grand_total) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jumlah pembayaran kurang dari total tagihan.');
        }

        DB::transaction(function () use ($servis, $data) {

            $kembalian = $data['jumlah_bayar'] - $servis->grand_total;

            Pembayaran::create([
                'servis_id'        => $servis->id,
                'tanggal'          => now(),
                'total_jasa'       => $servis->total_jasa,
                'total_sparepart'  => $servis->total_sparepart,
                'grand_total'      => $servis->grand_total,
                'bayar'            => $data['jumlah_bayar'],
                'kembalian'        => $kembalian,
                'metode'           => $data['metode_pembayaran'] == 'Tunai'
                                        ? 'Cash'
                                        : $data['metode_pembayaran'],
                'status'           => 'Lunas',
            ]);;

        });

        return redirect()
            ->route('servis.transaction', $servis)
            ->with('success', 'Pembayaran berhasil disimpan.');
    }
}