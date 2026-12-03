<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VendorResource;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VendorController extends Controller
{
    /**
     * Display all vendors.
     */
    public function index(): AnonymousResourceCollection
    {
        $vendors = Vendor::query()
            ->orderByDesc('id')
            ->get();

        return VendorResource::collection($vendors);
    }

    /**
     * Store a newly created vendor.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->validationRules());
        $vendor = Vendor::query()->create($validated);

        return (new VendorResource($vendor))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display one vendor.
     */
    public function show(Vendor $vendor): VendorResource
    {
        return new VendorResource($vendor);
    }

    /**
     * Update an existing vendor.
     * PUT expects all required vendor fields, consistent with a full update.
     */
    public function update(Request $request, Vendor $vendor): VendorResource
    {
        $validated = $request->validate($this->validationRules(partial: true));
        $vendor->fill($validated)->save();

        return new VendorResource($vendor->refresh());
    }

    /**
     * Remove a vendor.
     */
    public function destroy(Vendor $vendor): Response
    {
        $vendor->delete();

        return response()->noContent();
    }

    /**
     * Validation rules shared by POST and PUT.
     *
     * @return array<string, array<int, string>>
     */
    private function validationRules(bool $partial = false): array
    {
        $rules = [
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

        if ($partial) {
            return array_map(static fn (array $rule): array => ['sometimes', ...$rule], $rules);
        }

        return $rules;
    }
}
