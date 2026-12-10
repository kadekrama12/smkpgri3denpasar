<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pengaturan akses CRUD per peran.
     *
     * Superadmin memakai tabel ini untuk
     * MENONAKTIFKAN fitur tambah / ubah /
     * hapus untuk peran admin dan osis.
     */
    public function up(): void
    {
        if (! Schema::hasTable('role_fitur')) {
            Schema::create(
                'role_fitur',
                function (Blueprint $table) {

                    $table->id();

                    $table->enum('role', [
                        'admin',
                        'osis',
                    ]);

                    $table->enum('fitur', [
                        'create',
                        'update',
                        'delete',
                    ]);

                    $table->boolean('aktif')
                        ->default(true);

                    $table->timestamps();

                    $table->unique([
                        'role',
                        'fitur',
                    ]);
                }
            );
        }

        /* Default: semua fitur aktif. */
        foreach (['admin', 'osis'] as $role) {
            foreach (['create', 'update', 'delete'] as $fitur) {
                DB::table('role_fitur')->updateOrInsert(
                    [
                        'role' => $role,
                        'fitur' => $fitur,
                    ],
                    [
                        'aktif' => true,
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('role_fitur');
    }
};
