<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offline_sales', function (Blueprint $table) {
            $table->id();
            $table->string('sale_code', 32)->unique();
            $table->foreignId('booth_id')->constrained('booths')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('product_name', 150);
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);
            $table->string('payment_method', 60)->default('Tunai');
            $table->string('customer_name', 120)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('deduct_stock')->default(true);
            $table->timestamp('sold_at')->useCurrent();
            $table->timestamps();

            $table->index(['booth_id', 'sold_at']);
            $table->index(['product_id', 'sold_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offline_sales');
    }
};
