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
            $table->string('tconst')->nullable()->unique()->after('id');
        });

        Schema::table('people', function (Blueprint $table) {
            $table->string('nconst')->nullable()->unique()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropUnique(['tconst']);
            $table->dropColumn('tconst');
        });

        Schema::table('people', function (Blueprint $table) {
            $table->dropUnique(['nconst']);
            $table->dropColumn('nconst');
        });
    }
};
