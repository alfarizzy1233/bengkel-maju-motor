<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use App\Models\DetailServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailServisController extends Controller
{
    /**
     * Menyimpan jasa ke transaksi servis.
     */
    public function store(Request $request, Servis $servis)
    {
        $request->validate([
            'nama_jasa' => 'required|string|max:100',
            'harga'     => 'required|numeric|min:0',
            'qty'       => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $servis) {

            $subtotal = $request->harga * $request->qty;

            DetailServis::create([
                'servis_id' => $servis->id,
                'nama_jasa' => $request->nama_jasa,
                'harga'     => $request->harga,
                'qty'       => $request->qty,
                'subtotal'  => $subtotal,
            ]);

            $totalJasa = $servis->detailServis()->sum('subtotal');

            $servis->update([
                'total_jasa' => $totalJasa,
                'grand_total' => $totalJasa + $servis->total_sparepart,
            ]);

        });

        return redirect()
            ->route('servis.transaction', $servis)
            ->with('success', 'Jasa berhasil ditambahkan.');
    }

    /**
     * Menghapus jasa dari transaksi.
     */
    public function destroy(DetailServis $detailServis)
    {
        $servis = $detailServis->servis;

        DB::transaction(function () use ($detailServis, $servis) {

            $detailServis->delete();

            $totalJasa = $servis->detailServis()->sum('subtotal');

            $servis->update([
                'total_jasa' => $totalJasa,
                'grand_total' => $totalJasa + $servis->total_sparepart,
            ]);

        });

        return redirect()
            ->route('servis.transaction', $servis)
            ->with('success', 'Jasa berhasil dihapus.');
    }
}