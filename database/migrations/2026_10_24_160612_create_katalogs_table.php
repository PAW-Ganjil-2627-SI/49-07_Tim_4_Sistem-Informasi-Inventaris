<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->string('kode', 20)->primary(); // Primary key bertipe varchar(20)
            $table->string('nama', 100);           // Nama barang varchar(100)
            $table->string('kategori', 50);        // Kategori varchar(50)
            $table->string('satuan', 20);          // Satuan varchar(20)
            $table->integer('stok');               // Stok bertipe integer
            $table->timestamps();                  // Created_at & Updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};