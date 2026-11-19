<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:roles', function (): void {
    $this->line('Role tersedia: admin, staff');
    $this->line('Akun demo dibuat melalui: php artisan db:seed');
})->purpose('Menampilkan informasi role aplikasi Inventaris Vendor');
