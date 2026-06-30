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
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade'); // Link ke tabel Order
        $table->foreignId('product_id')->constrained(); // Link ke Produk
        $table->integer('quantity'); // Jumlah beli
        $table->decimal('price', 15, 2); // Harga saat dibeli (jaga-jaga kalau harga produk berubah nanti)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
