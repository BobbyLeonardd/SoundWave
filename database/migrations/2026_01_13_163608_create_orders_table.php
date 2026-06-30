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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('invoice_number')->unique();
        $table->decimal('total_price', 15, 2); // Harga barang
        $table->decimal('shipping_cost', 15, 2); // Ongkir
        $table->decimal('grand_total', 15, 2); // Total + Ongkir
        $table->string('shipping_address'); // Alamat kirim
        $table->string('status')->default('pending'); // pending, paid, sent
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
