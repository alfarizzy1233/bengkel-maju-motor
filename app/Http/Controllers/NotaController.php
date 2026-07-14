<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Servis;

class NotaController extends Controller
{
    /**
     * Menampilkan nota transaksi.
     */
    public function show(Servis $servis)
    {
        $servis->load([
            'pelanggan',
            'kendaraan',
            'mekanik',
            'detailServis',
            'detailSpareparts.sparepart',
            'pembayaran'
        ]);

        if (!$servis->pembayaran) {
            return redirect()
                ->route('servis.transaction', $servis)
                ->with('error', 'Transaksi belum dibayar.');
        }

        return view('nota.show', compact('servis'));
    }
    public function pdf(Servis $servis)
    {
        $servis->load([

            'pelanggan',

            'kendaraan',

            'mekanik',

            'detailServis',

            'detailSpareparts.sparepart',

            'pembayaran',

        ]);

        if (!$servis->pembayaran) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Transaksi belum dibayar.'
                );

        }

        $pdf = Pdf::loadView(
            'nota.show',
            compact('servis')
        );

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'Nota-'.$servis->kode_servis.'.pdf'
        );
    }
}