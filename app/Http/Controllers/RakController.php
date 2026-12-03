<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RakController extends Controller
{
    public function daftar()
    {
        $rak = Rak::orderByDesc('Kode_Rak')->get();
        return view('rak.index', compact('rak'));
    }

    public function create()
    {
        return view('rak.create');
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

        Rak::create($validated);
        return redirect()->route('rak.index')->with('success', 'Data rak berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $rak = Rak::findOrFail($id);
        return view('rak.edit', compact('rak'));
    }

    public function update(Request $request, string $id)
    {
        $rak = Rak::findOrFail($id);
        $validated = $request->validate([
            'Kode_Rak' => ['required', 'string', 'max:100', Rule::unique('rak', 'Kode_Rak')->ignore($rak->getKey(), 'Kode_Rak')],
            'Zona' => ['required', 'string', 'max:100'],
            'Lorong' => ['required', 'string', 'max:100'],
            'Level' => ['required', 'integer', 'min:1'],
            'kapasitas' => ['required', 'integer', 'min:0'],
            'isi_rak' => ['nullable', 'string', 'max:100'],
        ]);

        $rak->update($validated);
        return redirect()->route('rak.index')->with('success', 'Data rak berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Rak::findOrFail($id)->delete();
        return redirect()->route('rak.index')->with('success', 'Data rak berhasil dihapus.');
    }
}
