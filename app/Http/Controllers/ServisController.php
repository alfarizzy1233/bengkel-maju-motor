<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServisRequest;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Pelanggan;
use App\Models\Sparepart;
use App\Models\Servis;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    /**
     * Menampilkan daftar transaksi servis.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $servis = Servis::with([
                'pelanggan',
                'kendaraan',
                'mekanik'
            ])
            ->when($search, function ($query) use ($search) {

                $query->where('kode_servis', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('servis.index', compact(
            'servis',
            'search'
        ));
    }

    /**
     * Form tambah servis.
     */
    public function create()
    {
        return view('servis.create', [

            'pelanggans' => Pelanggan::orderBy('nama')->get(),

            'kendaraans' => Kendaraan::orderBy('nomor_polisi')->get(),

            'mekaniks' => Mekanik::orderBy('nama')->get(),

        ]);
    }

    /**
     * Simpan transaksi servis.
     */
    public function store(ServisRequest $request)
    {
        $kode = 'SRV-' . now()->format('YmdHis');

        $servis = Servis::create([

            'kode_servis'      => $kode,

            'pelanggan_id'     => $request->pelanggan_id,

            'kendaraan_id'     => $request->kendaraan_id,

            'mekanik_id'       => $request->mekanik_id,

            'tanggal_servis'   => $request->tanggal_servis,

            'keluhan'          => $request->keluhan,

            'diagnosa'         => $request->diagnosa,

            'total_jasa'       => 0,

            'total_sparepart'  => 0,

            'grand_total'      => 0,

            'status'           => 'Menunggu',

        ]);

        return redirect()
            ->route('servis.transaction', $servis)
            ->with('success', 'Transaksi servis berhasil dibuat.');
    }

    /**
     * Detail transaksi.
     */
    public function show(Servis $servis)
    {
        $servis->load([
            'pelanggan',
            'kendaraan',
            'mekanik',
            'detailServis',
            'detailSpareparts.sparepart'
        ]);

        return view('servis.show', compact('servis'));
    }

    /**
     * Form edit.
     */
    public function edit(Servis $servis)
    {
        return view('servis.edit', [

            'servis' => $servis,

            'pelanggans' => Pelanggan::orderBy('nama')->get(),

            'kendaraans' => Kendaraan::orderBy('nomor_polisi')->get(),

            'mekaniks' => Mekanik::orderBy('nama')->get(),

        ]);
    }

    /**
     * Update transaksi.
     */
    public function update(
        ServisRequest $request,
        Servis $servis
    ) {

        $servis->update($request->validated());

        return redirect()
            ->route('servis.index')
            ->with('success', 'Data servis berhasil diperbarui.');
    }

    /**
     * Hapus transaksi.
     */
    public function destroy(Servis $servis)
        {
            $servis->delete();

            return redirect()
                ->route('servis.index')
                ->with('success', 'Data servis berhasil dihapus.');
        }
        /**
    * Workspace transaksi servis.
    */
    public function transaction(Servis $servis)
    {
        $servis->load([
            'pelanggan',
            'kendaraan',
            'mekanik',
            'detailServis',
            'detailSpareparts.sparepart',
            'pembayaran'
        ]);

        $spareparts = Sparepart::orderBy('nama')->get();

        return view('servis.transaction', compact(
            'servis',
            'spareparts'
        ));
    }
}