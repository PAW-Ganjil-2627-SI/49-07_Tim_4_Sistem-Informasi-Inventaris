<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_opening_vendor_module(): void
    {
        $this->get('/vendors')->assertRedirect('/login');
    }

    public function test_admin_can_view_vendor_module_and_sees_delete_action(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createVendor();

        $this->actingAs($admin)
            ->get('/vendors')
            ->assertOk()
            ->assertSee('Tambah Vendor')
            ->assertSee('Edit')
            ->assertSee('Hapus');
    }

    public function test_staff_can_view_vendor_module_but_does_not_see_delete_action(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $this->createVendor();

        $this->actingAs($staff)
            ->get('/vendors')
            ->assertOk()
            ->assertSee('Tambah Vendor')
            ->assertSee('Edit')
            ->assertDontSee('Hapus');
    }

    public function test_staff_cannot_delete_vendor_even_when_calling_delete_endpoint_directly(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $vendor = $this->createVendor();

        $this->actingAs($staff)
            ->delete(route('vendors.destroy', $vendor))
            ->assertForbidden();

        $this->assertDatabaseHas('vendors', ['id' => $vendor->id]);
    }

    public function test_admin_can_delete_vendor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $vendor = $this->createVendor();

        $this->actingAs($admin)
            ->delete(route('vendors.destroy', $vendor))
            ->assertRedirect(route('vendors.index'));

        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
    }

    public function test_staff_can_create_and_update_vendor(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff);

        $this->post(route('vendors.store'), $this->vendorPayload('Vendor Baru'))
            ->assertRedirect();

        $vendor = Vendor::query()->where('company_name', 'Vendor Baru')->firstOrFail();

        $this->put(route('vendors.update', $vendor), $this->vendorPayload('Vendor Diperbarui'))
            ->assertRedirect(route('vendors.show', $vendor));

        $this->assertDatabaseHas('vendors', [
            'id' => $vendor->id,
            'company_name' => 'Vendor Diperbarui',
        ]);
    }

    public function test_user_can_log_in_with_email_and_password(): void
    {
        $user = User::factory()->create([
            'email' => 'staff-login@example.test',
            'password' => 'Password123!',
            'role' => 'staff',
        ]);

        $this->post('/login', [
            'email' => 'staff-login@example.test',
            'password' => 'Password123!',
        ])->assertRedirect(route('vendors.index'));

        $this->assertAuthenticatedAs($user);
    }

    private function createVendor(): Vendor
    {
        return Vendor::query()->create($this->vendorPayload('Vendor Uji'));
    }

    private function vendorPayload(string $companyName): array
    {
        return [
            'company_name' => $companyName,
            'supplier_type' => 'Supplier Umum',
            'status' => 'Aktif',
            'address' => 'Jl. Pengujian Nomor 10',
            'city' => 'Bandung',
            'legal_status' => 'Terdaftar',
            'documents_status' => 'Sudah Lengkap',
            'pic_name' => 'Petugas Uji',
            'pic_position' => 'Staff Procurement',
            'email' => 'vendor@example.test',
        ];
    }
}
