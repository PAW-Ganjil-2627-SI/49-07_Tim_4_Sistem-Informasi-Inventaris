<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use App\Models\Katalog;
use Illuminate\Http\Request;

class KatalogApiController extends Controller
{
    public function index()
    {
        return BarangResource::collection(Katalog::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:barang,kode',
            'nama' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'stok' => 'required|integer',
        ]);

        $katalog = Katalog::create($validated);

        return (new BarangResource($katalog))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Katalog $katalog)
    {
        return new BarangResource($katalog);
    }

    public function update(Request $request, Katalog $katalog)
    {
        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:100',
            'kategori' => 'sometimes|required|string|max:50',
            'satuan' => 'sometimes|required|string|max:20',
            'stok' => 'sometimes|required|integer',
        ]);

        $katalog->update($validated);

        return new BarangResource($katalog);
    }

    public function destroy(Katalog $katalog)
    {
        $katalog->delete();

        return response()->noContent();
    }
}