<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KatalogApiController extends Controller
{
    public function index()
    {
        return BarangResource::collection(Katalog::query()->orderBy('nama')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('barang', 'kode')],
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'spesifikasi_teknis' => ['required', 'string', 'max:5000'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $item = Katalog::create($validated);
        return (new BarangResource($item))->response()->setStatusCode(201);
    }

    public function show(Katalog $katalog)
    {
        return new BarangResource($katalog);
    }

    public function update(Request $request, Katalog $katalog)
    {
        $validated = $request->validate([
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'kategori' => ['sometimes', 'required', 'string', 'max:50'],
            'spesifikasi_teknis' => ['sometimes', 'required', 'string', 'max:5000'],
            'satuan' => ['sometimes', 'required', 'string', 'max:20'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $katalog->update($validated);
        return new BarangResource($katalog->refresh());
    }

    public function destroy(Katalog $katalog)
    {
        $katalog->delete();
        return response()->noContent();
    }
}
