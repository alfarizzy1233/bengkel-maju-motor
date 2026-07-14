<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Sparepart;
use App\Models\Servis;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();

        $totalKendaraan = Kendaraan::count();

        $totalMekanik = Mekanik::count();

        $totalSparepart = Sparepart::count();

        $totalServis = Servis::count();

        $servisMenunggu = Servis::where('status','Menunggu')->count();

        $servisDiproses = Servis::where('status','Diproses')->count();

        $servisSelesai = Servis::where('status','Selesai')->count();

        $servisDibayar = Servis::where('status','Dibayar')->count();

        $pendapatan = Servis::sum('grand_total');

        $servisBulanan = Servis::select(
                DB::raw('MONTH(tanggal_servis) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal_servis)'))
            ->orderBy(DB::raw('MONTH(tanggal_servis)'))
            ->get();

        $pendapatanBulanan = Servis::select(
                DB::raw('MONTH(tanggal_servis) as bulan'),
                DB::raw('SUM(grand_total) as total')
            )
            ->where('status', 'Dibayar')
            ->groupBy(DB::raw('MONTH(tanggal_servis)'))
            ->orderBy(DB::raw('MONTH(tanggal_servis)'))
            ->get();
        $stokMenipis = Sparepart::where('stok', '<=', 10)
            ->orderBy('stok')
            ->get();

        return view('dashboard.index', compact(

            'totalPelanggan',

            'totalKendaraan',

            'totalMekanik',

            'totalSparepart',

            'totalServis',

            'servisMenunggu',

            'servisDiproses',

            'servisSelesai',

            'servisDibayar',

            'pendapatan',

            'servisBulanan',

            'pendapatanBulanan',
            
            'stokMenipis',

        ));
    }
}