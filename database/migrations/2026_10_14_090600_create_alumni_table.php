<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();

            $table->string('nama');

            $table->string('nis')->nullable();

            $table->string('program')->nullable();

            $table->string('tahun_lulus')->nullable();

            $table->string('jabatan')->nullable();

            $table->string('perusahaan')->nullable();

            $table->string('foto')->nullable();

            $table->text('testimoni')->nullable();

            $table->integer('sort_order')
                ->default(0);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};