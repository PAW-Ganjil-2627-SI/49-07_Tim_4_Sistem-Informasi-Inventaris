<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guest_sees_the_login_page(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke akun');
    }

    public function test_guest_root_path_redirects_to_login(): void
    {
        $this->get('/')
            ->assertRedirect('/login');
    }
}
