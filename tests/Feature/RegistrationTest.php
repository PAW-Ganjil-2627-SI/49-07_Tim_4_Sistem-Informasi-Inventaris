<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_registration_page(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun baru')
            ->assertSee('Konfirmasi password');
    }

    public function test_registration_creates_a_staff_account_and_logs_the_user_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Staff Baru',
            'email' => 'staff.baru@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $user = User::query()->where('email', 'staff.baru@example.test')->firstOrFail();

        $response->assertRedirect(route('vendors.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('staff', $user->role);
        $this->assertNotSame('Password123!', $user->password);
        $this->assertTrue(password_verify('Password123!', $user->password));
    }

    public function test_public_registration_cannot_assign_admin_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'User Coba Admin',
            'email' => 'not-admin@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ])->assertRedirect(route('vendors.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'not-admin@example.test',
            'role' => 'staff',
        ]);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'existing@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'new@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
    }
}
