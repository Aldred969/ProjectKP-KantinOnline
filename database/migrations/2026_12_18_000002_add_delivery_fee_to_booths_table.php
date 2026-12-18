<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom tarif delivery yang dapat diatur sendiri oleh tiap warung/penjual.
     */
    public function up(): void
    {
        Schema::table('booths', function (Blueprint $table) {
            $table->decimal('delivery_fee', 10, 2)->default(1500.00)->after('payment_info');
        });
    }

    public function down(): void
    {
        Schema::table('booths', function (Blueprint $table) {
            $table->dropColumn('delivery_fee');
        });
    }
};
