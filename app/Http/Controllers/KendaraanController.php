<?php

namespace App\Http\Controllers;

use App\Http\Requests\KendaraanRequest;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    /**
     * Menampilkan daftar kendaraan.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $kendaraans = Kendaraan::with('pelanggan')
            ->when($search, function ($query) use ($search) {
                $query->where('merk', 'like', "%{$search}%")
                    ->orWhere('tipe', 'like', "%{$search}%")
                    ->orWhere('nomor_polisi', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kendaraan.index', compact(
            'kendaraans',
            'search'
        ));
    }

    /**
     * Menampilkan form tambah kendaraan.
     */
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('kendaraan.create', compact('pelanggans'));
    }

    /**
     * Menyimpan kendaraan baru.
     */
    public function store(KendaraanRequest $request)
    {
        Kendaraan::create($request->validated());

        return redirect()
            ->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kendaraan.
     */
    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load('pelanggan');

        return view('kendaraan.show', compact('kendaraan'));
    }

    /**
     * Menampilkan form edit kendaraan.
     */
    public function edit(Kendaraan $kendaraan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('kendaraan.edit', compact(
            'kendaraan',
            'pelanggans'
        ));
    }

    /**
     * Memperbarui data kendaraan.
     */
    public function update(KendaraanRequest $request, Kendaraan $kendaraan)
    {
        $kendaraan->update($request->validated());

        return redirect()
            ->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    /**
     * Menghapus kendaraan.
     */
    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return redirect()
            ->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}