<?php

namespace App\Http\Controllers;

use App\Http\Requests\SparepartRequest;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    /**
     * Menampilkan daftar sparepart.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $spareparts = Sparepart::when($search, function ($query) use ($search) {

                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%")
                      ->orWhere('satuan', 'like', "%{$search}%");

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sparepart.index', compact(
            'spareparts',
            'search'
        ));
    }

    /**
     * Form tambah sparepart.
     */
    public function create()
    {
        return view('sparepart.create');
    }

    /**
     * Simpan sparepart baru.
     */
    public function store(SparepartRequest $request)
    {
        Sparepart::create($request->validated());

        return redirect()
            ->route('sparepart.index')
            ->with('success', 'Data sparepart berhasil ditambahkan.');
    }

    /**
     * Detail sparepart.
     */
    public function show(Sparepart $sparepart)
    {
        return view('sparepart.show', compact('sparepart'));
    }

    /**
     * Form edit sparepart.
     */
    public function edit(Sparepart $sparepart)
    {
        return view('sparepart.edit', compact('sparepart'));
    }

    /**
     * Update sparepart.
     */
    public function update(SparepartRequest $request, Sparepart $sparepart)
    {
        $sparepart->update($request->validated());

        return redirect()
            ->route('sparepart.index')
            ->with('success', 'Data sparepart berhasil diperbarui.');
    }

    /**
     * Hapus sparepart.
     */
    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();

        return redirect()
            ->route('sparepart.index')
            ->with('success', 'Data sparepart berhasil dihapus.');
    }
}