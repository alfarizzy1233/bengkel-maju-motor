<?php

namespace App\Http\Controllers;

use App\Http\Requests\DetailSparepartRequest;
use App\Models\DetailSparepart;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\Support\Facades\DB;

class DetailSparepartController extends Controller
{
    /**
     * Menambahkan sparepart ke transaksi servis.
     */
    public function store(
        DetailSparepartRequest $request,
        Servis $servis
    ) {
        $data = $request->validated();

        DB::transaction(function () use ($data, $servis) {

            $sparepart = Sparepart::where('id', $data['sparepart_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($sparepart->stok < $data['qty']) {

                throw new \Exception(
                    'Stok sparepart tidak mencukupi.'
                );

            }

            $subtotal = $sparepart->harga * $data['qty'];

            DetailSparepart::create([

                'servis_id'    => $servis->id,

                'sparepart_id' => $sparepart->id,

                'harga'        => $sparepart->harga,

                'qty'          => $data['qty'],

                'subtotal'     => $subtotal,

            ]);

            $sparepart->decrement(
                'stok',
                $data['qty']
            );

            $totalSparepart = $servis
                ->detailSpareparts()
                ->sum('subtotal');

            $servis->update([

                'total_sparepart' => $totalSparepart,

                'grand_total' =>
                    $servis->total_jasa +
                    $totalSparepart,

            ]);

        });

        return redirect()
            ->route('servis.transaction', $servis)
            ->with(
                'success',
                'Sparepart berhasil ditambahkan.'
            );
    }

    /**
     * Menghapus sparepart dari transaksi.
     */
    public function destroy(
        DetailSparepart $detailSparepart
    ) {

        $servis = $detailSparepart->servis;

        DB::transaction(function () use (
            $detailSparepart,
            $servis
        ) {

            $sparepart = $detailSparepart->sparepart;

            $sparepart->increment(
                'stok',
                $detailSparepart->qty
            );

            $detailSparepart->delete();

            $totalSparepart = $servis
                ->detailSpareparts()
                ->sum('subtotal');

            $servis->update([
                'total_sparepart' => $totalSparepart,
                'grand_total'     => $servis->total_jasa + $totalSparepart,
            ]);

        });

        return redirect()
            ->route('servis.transaction', $servis)
            ->with('success', 'Sparepart berhasil dihapus.');
    }
}