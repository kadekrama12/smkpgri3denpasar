<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();

            $table->string('title');

            $table->string('slug')->unique();

            $table->string('excerpt')->nullable();

            $table->longText('content')->nullable();

            $table->string('image')->nullable();

            $table->string('kategori')->nullable();

            $table->string('penulis')->nullable();

            $table->date('published_at')->nullable();

            $table->boolean('is_featured')
                ->default(false);

            $table->integer('sort_order')
                ->default(0);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};