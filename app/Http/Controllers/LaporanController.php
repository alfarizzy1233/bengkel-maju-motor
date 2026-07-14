<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Servis;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Servis::with([
            'pelanggan',
            'kendaraan',
            'mekanik',
            'pembayaran'
        ]);

        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'tanggal_servis',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_servis',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $laporan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPendapatan = (clone $query)
            ->where('status', 'Dibayar')
            ->sum('grand_total');

        return view(
            'laporan.index',
            compact(
                'laporan',
                'totalPendapatan'
            )
        );
    }
    public function pdf(Request $request)
    {
        $query = Servis::with([
            'pelanggan',
            'kendaraan',
            'mekanik',
            'pembayaran'
        ]);

        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'tanggal_servis',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_servis',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $laporan = $query
            ->latest()
            ->get();

        $totalPendapatan = $laporan
            ->where('status', 'Dibayar')
            ->sum('grand_total');

        $pdf = Pdf::loadView(
            'laporan.pdf',
            compact(
                'laporan',
                'totalPendapatan'
            )
        );

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download(
            'Laporan-Servis.pdf'
        );
    }
}