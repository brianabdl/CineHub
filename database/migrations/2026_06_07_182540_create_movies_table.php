<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->enum('type', ['movie', 'series'])->default('movie');
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->unsignedSmallInteger('runtime_minutes')->nullable();
            $table->text('synopsis')->nullable();
            $table->string('language', 8)->default('en');
            // IMDb-style aggregate rating on a 0–10 scale.
            $table->decimal('rating', 3, 1)->default(0);
            $table->unsignedInteger('votes')->default(0);
            $table->boolean('is_featured')->default(false);
            // Decorative hue (0–360) used to render the poster/backdrop placeholder gradient.
            $table->unsignedSmallInteger('backdrop_hue')->default(250);
            $table->timestamps();

            $table->index('type');
            $table->index('release_year');
            $table->index('rating');
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
