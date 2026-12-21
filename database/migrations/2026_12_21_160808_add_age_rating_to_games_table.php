<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            // Minimum player age (PEGI-style: 3, 7, 12, 16, 18). Defaults to "everyone".
            $table->unsignedTinyInteger('age_rating')->default(3)->after('genre');
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn('age_rating');
        });
    }
};
