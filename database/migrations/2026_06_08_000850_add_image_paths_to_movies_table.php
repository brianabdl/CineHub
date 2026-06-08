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
        Schema::table('movies', function (Blueprint $table) {
            // TMDb image paths (e.g. "/abc123.jpg"); full URLs are built with the configured image base.
            $table->string('poster_path')->nullable()->after('backdrop_hue');
            $table->string('backdrop_path')->nullable()->after('poster_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn(['poster_path', 'backdrop_path']);
        });
    }
};
