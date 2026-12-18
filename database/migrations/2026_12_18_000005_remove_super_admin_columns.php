<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghapus akun Super Admin bawaan beserta kolom is_super_admin pada users dan admins.
     * Tabel relasi terpisah (admins, penjuals, pembelis) tetap dipertahankan.
     */
    public function up(): void
    {
        // Hapus akun seeder superadmin beserta relasi booth/profilnya (cascade)
        DB::table('users')
            ->where('email', 'superadmin@koperasi.unsada.ac.id')
            ->delete();

        if (Schema::hasColumn('admins', 'is_super_admin')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dropIndex(['is_super_admin']);
                $table->dropColumn('is_super_admin');
            });
        }

        if (Schema::hasColumn('users', 'is_super_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['is_super_admin']);
                $table->dropColumn('is_super_admin');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'is_super_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_super_admin')->default(false)->after('role')->index();
            });
        }

        if (! Schema::hasColumn('admins', 'is_super_admin')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->boolean('is_super_admin')->default(false)->after('position')->index();
            });
        }
    }
};
