<?php

namespace App\Http\Controllers;

use App\Http\Requests\MekanikRequest;
use App\Models\Mekanik;
use Illuminate\Http\Request;

class MekanikController extends Controller
{
    /**
     * Menampilkan daftar mekanik.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $mekaniks = Mekanik::when($search, function ($query) use ($search) {

                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('keahlian', 'like', "%{$search}%")
                      ->orWhere('telepon', 'like', "%{$search}%");

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('mekanik.index', compact(
            'mekaniks',
            'search'
        ));
    }

    /**
     * Form tambah mekanik.
     */
    public function create()
    {
        return view('mekanik.create');
    }

    /**
     * Simpan mekanik baru.
     */
    public function store(MekanikRequest $request)
    {
        Mekanik::create($request->validated());

        return redirect()
            ->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    /**
     * Detail mekanik.
     */
    public function show(Mekanik $mekanik)
    {
        return view('mekanik.show', compact('mekanik'));
    }

    /**
     * Form edit mekanik.
     */
    public function edit(Mekanik $mekanik)
    {
        return view('mekanik.edit', compact('mekanik'));
    }

    /**
     * Update mekanik.
     */
    public function update(MekanikRequest $request, Mekanik $mekanik)
    {
        $mekanik->update($request->validated());

        return redirect()
            ->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil diperbarui.');
    }

    /**
     * Hapus mekanik.
     */
    public function destroy(Mekanik $mekanik)
    {
        $mekanik->delete();

        return redirect()
            ->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil dihapus.');
    }
}