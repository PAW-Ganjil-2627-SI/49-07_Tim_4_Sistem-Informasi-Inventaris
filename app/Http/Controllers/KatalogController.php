<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $query = Katalog::query();
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('spesifikasi_teknis', 'like', "%{$search}%");
            });
        }
        if ($kategori !== '' && $kategori !== 'all') {
            $query->where('kategori', $kategori);
        }

        return view('katalog.index', [
            'katalogs' => $query->orderBy('nama')->paginate(10)->withQueryString(),
            'search' => $search,
            'kategoriFilter' => $kategori,
            'categories' => Katalog::query()->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
            'totalItems' => Katalog::count(),
            'categoryCount' => Katalog::query()->distinct()->count('kategori'),
            'lowStockCount' => Katalog::where('stok', '<=', 5)->count(),
        ]);
    }

    public function create()
    {
        return view('katalog.create', ['katalog' => new Katalog()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->storeRules());
        Katalog::create($validated);

        return redirect()->route('katalog.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(string $katalog)
    {
        $katalog = Katalog::findOrFail($katalog);
        return view('katalog.show', compact('katalog'));
    }

    public function edit(string $katalog)
    {
        $katalog = Katalog::findOrFail($katalog);
        return view('katalog.edit', compact('katalog'));
    }

    public function update(Request $request, string $katalog)
    {
        $item = Katalog::findOrFail($katalog);
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'spesifikasi_teknis' => ['required', 'string', 'max:5000'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        // The primary key is intentionally immutable during an update.
        $item->update($validated);
        return redirect()->route('katalog.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(string $katalog)
    {
        Katalog::findOrFail($katalog)->delete();
        return redirect()->route('katalog.index')->with('success', 'Data barang berhasil dihapus.');
    }

    private function storeRules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('barang', 'kode')],
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'spesifikasi_teknis' => ['required', 'string', 'max:5000'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }
}
