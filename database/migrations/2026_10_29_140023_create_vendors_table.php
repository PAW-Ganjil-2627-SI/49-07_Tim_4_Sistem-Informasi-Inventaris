<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data vendor sudah diimpor dari proyek PHP lama. Jangan buat ulang tabelnya.
        if (Schema::hasTable('vendors')) {
            return;
        }

        Schema::create('vendors', function (Blueprint $table) {
            $table->increments('id');
            $table->string('company_name', 150);
            $table->string('supplier_type', 100);
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->string('address', 255);
            $table->string('city', 100);
            $table->string('legal_status', 100)->default('Terdaftar');
            $table->string('documents_status', 100)->default('Sudah Lengkap');
            $table->string('pic_name', 120);
            $table->string('pic_position', 120);
            $table->string('email', 150);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel agar data vendor legacy tidak terhapus oleh rollback.
    }
};
