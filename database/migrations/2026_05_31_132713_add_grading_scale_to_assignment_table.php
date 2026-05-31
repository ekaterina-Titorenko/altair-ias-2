<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignment', function (Blueprint $table) {
            $table->decimal('grade_5_from', 8, 2)->nullable()->after('max_score');
            $table->decimal('grade_4_from', 8, 2)->nullable()->after('grade_5_from');
            $table->decimal('grade_3_from', 8, 2)->nullable()->after('grade_4_from');
        });
    }

    public function down(): void
    {
        Schema::table('assignment', function (Blueprint $table) {
            $table->dropColumn(['grade_5_from', 'grade_4_from', 'grade_3_from']);
        });
    }
};