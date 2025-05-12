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
        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasColumn('schedules', 'teacher_id')) {
                $table->dropForeign(['teacher_id']);
                $table->dropColumn('teacher_id');
            }
            if (Schema::hasColumn('schedules', 'subject_id')) {
                $table->dropForeign(['subject_id']);
                $table->dropColumn('subject_id');
            }
            $table->foreignId('subject_offer_id')->nullable()->constrained('subject_offers')->onDelete('cascade')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasColumn('schedules', 'subject_offer_id')) {
                $table->dropForeign(['subject_offer_id']);
                $table->dropColumn('subject_offer_id');
            }
            $table->foreignId('teacher_id')->nullable()->constrained()->onDelete('cascade')->after('id');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade')->after('teacher_id');
        });
    }
};
