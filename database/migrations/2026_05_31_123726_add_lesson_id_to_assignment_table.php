<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignment', function (Blueprint $table) {
            $table->unsignedBigInteger('lesson_id')->nullable()->after('topic_id');

            $table->foreign('lesson_id')
                ->references('lesson_id')
                ->on('lesson')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('assignment', function (Blueprint $table) {
            $table->dropForeign(['lesson_id']);
            $table->dropColumn('lesson_id');
        });
    }
};