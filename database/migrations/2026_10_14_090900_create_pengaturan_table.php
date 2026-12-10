<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();

            $table->string('site_name')
                ->default('SMK PGRI 3 DENPASAR');

            $table->string('meta_title')->nullable();

            $table->string('meta_description')->nullable();

            $table->string('email')->nullable();

            $table->string('telepon')->nullable();

            $table->string('whatsapp')->nullable();

            $table->text('alamat')->nullable();

            $table->string('maps_url')->nullable();

            $table->string('facebook')->nullable();

            $table->string('instagram')->nullable();

            $table->string('youtube')->nullable();

            $table->string('tiktok')->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};