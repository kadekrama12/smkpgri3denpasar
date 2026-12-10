<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_keahlian', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();

            $table->string('title');

            $table->string('icon')->nullable();

            $table->string('tagline')->nullable();

            $table->text('description')->nullable();

            $table->longText('overview')->nullable();

            $table->string('image')->nullable();

            $table->string('hero_image')->nullable();

            $table->json('kompetensi')->nullable();

            $table->json('fasilitas')->nullable();

            $table->json('karier')->nullable();

            $table->integer('sort_order')
                ->default(0);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_keahlian');
    }
};