<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_sekolah', function (Blueprint $table) {
            $table->id();

            $table->string('nama_sekolah')
                ->default('SMK PGRI 3 DENPASAR');

            $table->string('npsn')->nullable();

            $table->string('tagline')->nullable();

            $table->text('deskripsi')->nullable();

            $table->text('alamat')->nullable();

            $table->string('kelurahan')->nullable();

            $table->string('kecamatan')->nullable();

            $table->string('kabupaten')->nullable();

            $table->string('provinsi')->nullable();

            $table->string('kode_pos')->nullable();

            $table->string('telepon')->nullable();

            $table->string('whatsapp')->nullable();

            $table->string('email')->nullable();

            $table->string('website')->nullable();

            $table->string('maps_url')->nullable();

            $table->string('logo')->nullable();

            $table->string('kepsek')->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_sekolah');
    }
};