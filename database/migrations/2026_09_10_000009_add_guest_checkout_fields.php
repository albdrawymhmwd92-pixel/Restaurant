<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('fulfillment_type')->default('dine_in')->after('status');
            $table->string('delivery_address')->nullable()->after('fulfillment_type');
            $table->string('payment_method')->default('pay_at_table')->after('delivery_address');
            $table->string('customer_email')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['fulfillment_type', 'delivery_address', 'payment_method', 'customer_email']);
        });
    }
};