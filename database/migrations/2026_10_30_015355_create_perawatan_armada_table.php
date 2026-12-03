<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perawatan_armada', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_seri', 50)->index();
            $table->date('tanggal_perawatan')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perawatan_armada');
    }
};
