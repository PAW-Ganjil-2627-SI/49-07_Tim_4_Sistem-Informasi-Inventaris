<?php

namespace Tests\Feature;

use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_can_list_vendors_and_show_one_vendor(): void
    {
        $vendor = Vendor::query()->create($this->vendorPayload());

        $this->getJson('/api/vendors')
            ->assertOk()
            ->assertJsonPath('data.0.id', $vendor->id)
            ->assertJsonPath('data.0.company_name', $vendor->company_name);

        $this->getJson('/api/vendors/'.$vendor->id)
            ->assertOk()
            ->assertJsonPath('data.id', $vendor->id)
            ->assertJsonPath('data.email', $vendor->email);
    }

    public function test_api_can_create_update_and_delete_vendor(): void
    {
        $this->postJson('/api/vendors', $this->vendorPayload())
            ->assertCreated()
            ->assertJsonPath('data.company_name', 'Vendor API Test');

        $vendor = Vendor::query()->where('email', 'vendor-api@example.test')->firstOrFail();

        $updatedPayload = $this->vendorPayload([
            'company_name' => 'Vendor API Updated',
            'status' => 'Tidak Aktif',
        ]);

        $this->putJson('/api/vendors/'.$vendor->id, $updatedPayload)
            ->assertOk()
            ->assertJsonPath('data.company_name', 'Vendor API Updated')
            ->assertJsonPath('data.status', 'Tidak Aktif');

        $this->deleteJson('/api/vendors/'.$vendor->id)
            ->assertNoContent();

        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
    }

    public function test_api_returns_422_for_invalid_vendor_payload(): void
    {
        $this->postJson('/api/vendors', [
            'company_name' => '',
            'email' => 'not-an-email',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'company_name',
                'supplier_type',
                'status',
                'address',
                'city',
                'legal_status',
                'documents_status',
                'pic_name',
                'pic_position',
                'email',
            ]);
    }

    public function test_api_returns_404_for_unknown_vendor_id(): void
    {
        $this->getJson('/api/vendors/999999')->assertNotFound();
        $this->putJson('/api/vendors/999999', $this->vendorPayload())->assertNotFound();
        $this->deleteJson('/api/vendors/999999')->assertNotFound();
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function vendorPayload(array $overrides = []): array
    {
        return array_merge([
            'company_name' => 'Vendor API Test',
            'supplier_type' => 'Supplier Umum',
            'status' => 'Aktif',
            'address' => 'Jl. Pengujian Nomor 10',
            'city' => 'Bandung',
            'legal_status' => 'Terdaftar',
            'documents_status' => 'Sudah Lengkap',
            'pic_name' => 'Petugas API',
            'pic_position' => 'Staff Procurement',
            'email' => 'vendor-api@example.test',
        ], $overrides);
    }
}
