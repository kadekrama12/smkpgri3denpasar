<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan role & status akun.
     *
     * Role:
     *  - superadmin : semua menu + kelola akun +
     *                 pengaturan akses CRUD
     *  - admin      : semua menu kecuali kelola
     *                 akun & pengaturan akses CRUD
     *  - osis       : hanya menu Berita
     */
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table(
            'users',
            function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'role')) {
                    $table->enum(
                        'role',
                        [
                            'superadmin',
                            'admin',
                            'osis',
                        ]
                    )
                        ->default('admin')
                        ->after('email');
                }

                if (! Schema::hasColumn('users', 'is_active')) {
                    $table->boolean('is_active')
                        ->default(true)
                        ->after('role');
                }
            }
        );

        /*
         | Akun admin yang sudah ada menjadi
         | superadmin, supaya tidak kehilangan
         | akses saat peran baru aktif.
         */
        DB::table('users')
            ->where('username', 'admin')
            ->update([
                'role' => 'superadmin',
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table(
            'users',
            function (Blueprint $table) {
                if (Schema::hasColumn('users', 'is_active')) {
                    $table->dropColumn('is_active');
                }

                if (Schema::hasColumn('users', 'role')) {
                    $table->dropColumn('role');
                }
            }
        );
    }
};
