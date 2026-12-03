<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RakResource;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RakController extends Controller
{
    public function index()
    {
        return RakResource::collection(Rak::query()->orderBy('Kode_Rak')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Kode_Rak' => ['required', 'string', 'max:100', 'unique:rak,Kode_Rak'],
            'Zona' => ['required', 'string', 'max:100'],
            'Lorong' => ['required', 'string', 'max:100'],
            'Level' => ['required', 'integer', 'min:1'],
            'kapasitas' => ['required', 'integer', 'min:0'],
            'isi_rak' => ['nullable', 'string', 'max:100'],
        ]);

        $rak = Rak::create($validated);
        return (new RakResource($rak))->response()->setStatusCode(201);
    }

    public function show(Rak $rak)
    {
        return new RakResource($rak);
    }

    public function update(Request $request, Rak $rak)
    {
        $validated = $request->validate([
            'Kode_Rak' => ['sometimes', 'required', 'string', 'max:100', Rule::unique('rak', 'Kode_Rak')->ignore($rak->getKey(), 'Kode_Rak')],
            'Zona' => ['sometimes', 'required', 'string', 'max:100'],
            'Lorong' => ['sometimes', 'required', 'string', 'max:100'],
            'Level' => ['sometimes', 'required', 'integer', 'min:1'],
            'kapasitas' => ['sometimes', 'required', 'integer', 'min:0'],
            'isi_rak' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $rak->update($validated);
        return new RakResource($rak->refresh());
    }

    public function destroy(Rak $rak)
    {
        $rak->delete();
        return response()->noContent();
    }
}
