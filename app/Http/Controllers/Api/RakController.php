<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RakResource;
use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index()
    {
        return RakResource::collection(Rak::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Kode_Rak' => 'required|string|max:100',
            'Zona' => 'required|string|max:100',
            'Lorong' => 'required|string|max:100',
            'Level' => 'required|integer',
            'kapasitas' => 'required|integer',
            'isi_rak' => 'nullable|string|max:100',
        ]);

        $rak = Rak::create($validated);

        return (new RakResource($rak))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Rak $rak)
    {
        return new RakResource($rak);
    }

    public function update(Request $request, Rak $rak)
    {
        $validated = $request->validate([
            'Kode_Rak' => 'required|string|max:100',
            'Zona' => 'required|string|max:100',
            'Lorong' => 'required|string|max:100',
            'Level' => 'required|integer',
            'kapasitas' => 'required|integer',
            'isi_rak' => 'nullable|string|max:100',
        ]);

        $rak->update($validated);

        return new RakResource($rak);
    }

    public function destroy(Rak $rak)
    {
        $rak->delete();

        return response()->noContent();
    }
}