<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel order_notifications untuk notifikasi interaktif pemesanan dan perubahan status
     * pada dashboard Pembeli dan Penjual.
     */
    public function up(): void
    {
        Schema::create('order_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('role_context', 20)->index(); // 'pembeli' atau 'penjual'
            $table->string('order_status', 20)->index(); // 'pesanan', 'diproses', 'siap'
            $table->string('title', 180);
            $table->text('message');
            $table->string('action_url', 255);
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'role_context', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_notifications');
    }
};
