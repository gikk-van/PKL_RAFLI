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
        Schema::table('respondents', function (Blueprint $table) {
            if (!Schema::hasColumn('respondents', 'saran_masukan')) {
                $table->text('saran_masukan')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respondents', function (Blueprint $table) {
            if (Schema::hasColumn('respondents', 'saran_masukan')) {
                $table->dropColumn('saran_masukan');
            }
        });
    }
};
