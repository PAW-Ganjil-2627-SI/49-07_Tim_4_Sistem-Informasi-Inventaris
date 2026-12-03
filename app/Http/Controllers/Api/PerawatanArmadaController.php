<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PerawatanArmadaResource;
use App\Models\PerawatanArmada;
use Illuminate\Http\Request;

class PerawatanArmadaController extends Controller
{
    public function index()
    {
        return PerawatanArmadaResource::collection(
            PerawatanArmada::query()->orderByDesc('tanggal_perawatan')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $item = PerawatanArmada::create($data);

        return (new PerawatanArmadaResource($item))->response()->setStatusCode(201);
    }

    public function show(PerawatanArmada $perawatanArmada)
    {
        return new PerawatanArmadaResource($perawatanArmada);
    }

    public function update(Request $request, PerawatanArmada $perawatanArmada)
    {
        $rules = [
            'nomor_seri' => ['sometimes', 'required', 'string', 'max:50'],
            'tanggal_perawatan' => ['sometimes', 'required', 'date'],
        ];
        $perawatanArmada->update($request->validate($rules));

        return new PerawatanArmadaResource($perawatanArmada->refresh());
    }

    public function destroy(PerawatanArmada $perawatanArmada)
    {
        $perawatanArmada->delete();
        return response()->noContent();
    }

    private function validationRules(): array
    {
        return [
            'nomor_seri' => ['required', 'string', 'max:50'],
            'tanggal_perawatan' => ['required', 'date'],
        ];
    }
}
