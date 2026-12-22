<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan pengaturan allow_cash_on_site agar penjual dapat mengaktifkan
     * atau menonaktifkan pilihan Bayar di Tempat (Tunai di Warung).
     */
    public function up(): void
    {
        Schema::table('booths', function (Blueprint $table) {
            $table->boolean('allow_cash_on_site')->default(true)->after('delivery_fee');
        });
    }

    public function down(): void
    {
        Schema::table('booths', function (Blueprint $table) {
            $table->dropColumn('allow_cash_on_site');
        });
    }
};
