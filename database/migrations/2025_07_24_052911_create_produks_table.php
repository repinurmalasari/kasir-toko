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
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained()
            ->cascadeOnDelete()
            ->noActionOnUpdate();
            $table->string('kode_produk')->unique();
            $table->string('nama_produk');
            $table->unsignedInteger('harga_produk');  // Harga modal/beli
            $table->unsignedInteger('margin')->default(0);  // Margin keuntungan dalam persen
            $table->unsignedInteger('diskon')->default(0);  // Diskon dalam persen
            $table->unsignedInteger('harga');         // Harga jual setelah margin dan diskon
            $table->integer('stok')->default(0);
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
