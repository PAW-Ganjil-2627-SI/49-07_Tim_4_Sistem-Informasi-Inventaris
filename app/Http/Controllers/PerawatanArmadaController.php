<?php

namespace App\Http\Controllers;

use App\Models\PerawatanArmada;
use Illuminate\Http\Request;

class PerawatanArmadaController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('keyword', ''));

        $query = PerawatanArmada::query();
        if ($keyword !== '') {
            $query->where('nomor_seri', 'like', "%{$keyword}%");
        }

        $perawatan = $query->orderByDesc('tanggal_perawatan')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        $all = PerawatanArmada::query()->get();

        return view('perawatan.index', [
            'perawatan' => $perawatan,
            'keyword' => $keyword,
            'totalData' => $all->count(),
            'jmlFk' => $all->filter(fn ($item) => str_starts_with(strtolower($item->nomor_seri), 'fk_'))->count(),
            'jmlTrPu' => $all->filter(fn ($item) => str_starts_with(strtolower($item->nomor_seri), 'tr_') || str_starts_with(strtolower($item->nomor_seri), 'pu_'))->count(),
        ]);
    }

    public function create()
    {
        return view('perawatan.create', ['perawatan' => new PerawatanArmada()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        PerawatanArmada::create($validated);

        return redirect()->route('perawatan.index')->with('success', 'Jadwal perawatan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $perawatan = PerawatanArmada::findOrFail($id);
        return view('perawatan.edit', compact('perawatan'));
    }

    public function update(Request $request, int $id)
    {
        $perawatan = PerawatanArmada::findOrFail($id);
        $perawatan->update($request->validate($this->validationRules()));

        return redirect()->route('perawatan.index')->with('success', 'Jadwal perawatan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        PerawatanArmada::findOrFail($id)->delete();
        return redirect()->route('perawatan.index')->with('success', 'Jadwal perawatan berhasil dihapus.');
    }

    private function validationRules(): array
    {
        return [
            'nomor_seri' => ['required', 'string', 'max:50'],
            'tanggal_perawatan' => ['required', 'date'],
        ];
    }
}
