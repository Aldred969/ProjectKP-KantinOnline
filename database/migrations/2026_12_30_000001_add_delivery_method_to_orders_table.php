<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_method', 20)->default('pickup')->after('payment_method');
        });

        // Sinkronkan data pesanan lama yang menggunakan metode Delivery atau memiliki ongkir > 0
        DB::table('orders')
            ->where('payment_method', 'Delivery / Diantarkan')
            ->orWhere('delivery_fee', '>', 0)
            ->update(['delivery_method' => 'delivery']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('delivery_method');
        });
    }
};
