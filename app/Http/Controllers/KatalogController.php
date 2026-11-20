<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Display a listing of the resource. (READ - Index dengan Filter & Search)
     */
    public function index(Request $request)
    {
        $query = Katalog::query();

        // Fitur Pencarian berdasarkan 'kode' atau 'nama' barang
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode', 'LIKE', "%{$search}%")
                  ->orWhere('nama', 'LIKE', "%{$search}%");
            });
        }

        // Fitur Filter berdasarkan 'kategori'
        if ($request->has('kategori') && $request->kategori != '' && $request->kategori != 'all') {
            $query->where('kategori', $request->kategori);
        }

        $katalogs = $query->get();

        return view('index', compact('katalogs'));
    }

    /**
     * Show the form for creating a new resource. (CREATE - Form)
     */
    public function create()
    {
        return view('katalog.create');
    }

    /**
     * Store a newly created resource in storage. (CREATE - Proses Simpan)
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode'     => 'required|string|max:20|unique:barang,kode',
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan'   => 'required|string|max:20',
            'stok'     => 'required|integer',
        ]);

        Katalog::create($request->all());

        return redirect()->route('katalog.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource. (READ - Detail)
     */
    public function show($kode)
    {
        $katalog = Katalog::findOrFail($kode);
        return view('katalog.show', compact('katalog'));
    }

    /**
     * Show the form for editing the specified resource. (UPDATE - Form)
     */
    public function edit($kode)
    {
        $katalog = Katalog::findOrFail($kode);
        return view('detail', compact('katalog'));
    }

    /**
     * Update the specified resource in storage. (UPDATE - Proses Ubah)
     */
    public function update(Request $request, $kode)
    {
        $katalog = Katalog::findOrFail($kode);

        $request->validate([
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan'   => 'required|string|max:20',
            'stok'     => 'required|integer',
        ]);

        $katalog->update($request->all());

        return redirect()->route('katalog.index')->with('success', 'Data barang berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage. (DELETE)
     */
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Aksi tidak diizinkan. Hanya Admin yang dapat menghapus data.');
        }
    
        $katalog = Katalog::findOrFail($id);
        $katalog->delete();
    
        return redirect()->route('katalog.index')->with('success', 'Data berhasil dihapus.');
    }
}