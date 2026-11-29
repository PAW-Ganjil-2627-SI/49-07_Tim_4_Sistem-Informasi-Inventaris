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
        return PerawatanArmadaResource::collection(PerawatanArmada::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new PerawatanArmadaResource(PerawatanArmada::create($data));
    }

    public function show(PerawatanArmada $perawatanArmada)
    {
        return new PerawatanArmadaResource($perawatanArmada);
    }

    public function update(Request $request, PerawatanArmada $perawatanArmada)
    {
        $perawatanArmada->update($request->validate($this->aturan()));

        return new PerawatanArmadaResource($perawatanArmada);
    }

    public function destroy(PerawatanArmada $perawatanArmada)
    {
        $perawatanArmada->delete();

        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'nomor_seri' => 'required|max:50',
            'tanggal_perawatan' => 'required|date',
        ];
    }
}
