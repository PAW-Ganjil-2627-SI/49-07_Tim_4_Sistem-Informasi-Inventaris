<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Controls the JSON representation returned by the Vendor API.
 *
 * @mixin \App\Models\Vendor
 */
class VendorResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'supplier_type' => $this->supplier_type,
            'status' => $this->status,
            'address' => $this->address,
            'city' => $this->city,
            'legal_status' => $this->legal_status,
            'documents_status' => $this->documents_status,
            'pic_name' => $this->pic_name,
            'pic_position' => $this->pic_position,
            'email' => $this->email,
            'created_at' => $this->created_at,
        ];
    }
}
