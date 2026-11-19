<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Vendor::class);

        $query = Vendor::query();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('company_name', 'like', "%{$search}%")
                    ->orWhere('supplier_type', 'like', "%{$search}%")
                    ->orWhere('pic_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['Aktif', 'Tidak Aktif'], true)) {
            $query->where('status', $status);
        }

        $vendors = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('vendors.index', [
            'vendors' => $vendors,
            'search' => $search,
            'statusFilter' => $status,
            'totalVendors' => Vendor::count(),
            'activeVendors' => Vendor::where('status', 'Aktif')->count(),
            'inactiveVendors' => Vendor::where('status', 'Tidak Aktif')->count(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Vendor::class);

        return view('vendors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Vendor::class);

        $data = $request->validate($this->validationRules());
        $vendor = Vendor::create($data);

        return redirect()
            ->route('vendors.show', $vendor)
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function show(Vendor $vendor): View
    {
        Gate::authorize('view', $vendor);

        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor): View
    {
        Gate::authorize('update', $vendor);

        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor): RedirectResponse
    {
        Gate::authorize('update', $vendor);

        $data = $request->validate($this->validationRules());
        $vendor->fill($data)->save();

        return redirect()
            ->route('vendors.show', $vendor)
            ->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        // Defense in depth: the route middleware and the model policy both
        // enforce that only Admin can delete a vendor.
        Gate::authorize('delete', $vendor);

        $vendor->delete();

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }

    private function validationRules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:150'],
            'supplier_type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'legal_status' => ['required', 'string', 'max:100'],
            'documents_status' => ['required', 'string', 'max:100'],
            'pic_name' => ['required', 'string', 'max:120'],
            'pic_position' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
        ];
    }
}
