<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'major_id')) {
                // DB::statement("ALTER TABLE students DROP FOREIGN KEY IF EXISTS students_major_id_foreign");
                // DB::statement("DROP INDEX IF EXISTS students_major_id_foreign ON students");
                $table->dropForeign(['major_id']);
                $table->dropIndex(['major_id']);
                $table->dropColumn('major_id');
            }

            if (Schema::hasColumn('students', 'batch_id')) {
                // DB::statement("ALTER TABLE students DROP FOREIGN KEY IF EXISTS students_batch_id_foreign");
                // DB::statement("DROP INDEX IF EXISTS students_batch_id_foreign ON students");
                $table->dropForeign(['batch_id']);
                $table->dropIndex(['batch_id']);
                $table->dropColumn('batch_id');

            }

            if (Schema::hasColumn('students', 'classes_id')) {
                // DB::statement("ALTER TABLE students DROP FOREIGN KEY IF EXISTS students_classes_id_foreign");
                // DB::statement("DROP INDEX IF EXISTS students_classes_id_foreign ON students");
                $table->dropForeign(['classes_id']);
                $table->dropIndex(['classes_id']);
                $table->dropColumn('classes_id');
            }

            $table->foreignId('major_id')->nullable()->after('id')->constrained('majors')->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->after('major_id')->constrained('batches')->nullOnDelete();
            $table->foreignId('classes_id')->nullable()->after('batch_id')->constrained('classes')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'major_id')) {
                $table->foreignId('major_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('students', 'batch_id')) {
                $table->foreignId('batch_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('students', 'classes_id')) {
                $table->foreignId('classes_id')->constrained()->onDelete('cascade');
            }
        });
    }
};
