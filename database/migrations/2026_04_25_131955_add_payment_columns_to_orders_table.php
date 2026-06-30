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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_method')->nullable()->after('shipping_address');
            $table->string('payment_method')->nullable()->after('shipping_method');
            $table->string('payment_code')->unique()->nullable()->after('payment_method');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending')->after('payment_code');
            $table->dateTime('payment_expired_at')->nullable()->after('payment_status');
            $table->date('estimated_delivery')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_method',
                'payment_method',
                'payment_code',
                'payment_status',
                'payment_expired_at',
                'estimated_delivery'
            ]);
        });
    }
};
