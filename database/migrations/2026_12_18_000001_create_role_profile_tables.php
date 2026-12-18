<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel relasi terpisah untuk masing-masing role (admins, penjuals, pembelis)
     * serta flag is_super_admin untuk 1 akun Admin dengan akses keseluruhan fitur.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_super_admin')->default(false)->after('role')->index();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('position', 120)->default('Kepala Koperasi UMKM');
            $table->boolean('is_super_admin')->default(false)->index();
            $table->string('phone', 25)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('penjuals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('owner_name', 120);
            $table->string('phone', 25)->nullable();
            $table->text('address')->nullable();
            $table->string('status', 30)->default('aktif');
            $table->timestamps();
        });

        Schema::create('pembelis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_name', 120);
            $table->string('phone', 25)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelis');
        Schema::dropIfExists('penjuals');
        Schema::dropIfExists('admins');

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['is_super_admin']);
            $table->dropColumn('is_super_admin');
        });
    }
};
