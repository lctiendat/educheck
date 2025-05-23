<?php

use App\Helpers\MigrateHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'major_id')) {
                if (MigrateHelper::foreignKeyExists('students', 'students_major_id_foreign')) {
                    $table->dropForeign(['major_id']);
                }
                
                if (MigrateHelper::indexExists('students', 'students_major_id_foreign')) {
                    $table->dropIndex('students_major_id_foreign');
                }
                $table->dropColumn('major_id');
            }
            if (Schema::hasColumn('students', 'batch_id')) {
                if (MigrateHelper::foreignKeyExists('students', 'students_batch_id_foreign')) {
                    $table->dropForeign(['batch_id']);
                }

                if (MigrateHelper::indexExists('students', 'students_batch_id_foreign')) {
                    $table->dropIndex('students_batch_id_foreign');
                }
                $table->dropColumn('batch_id');
            }
            if (Schema::hasColumn('students', 'classes_id')) {
                if (MigrateHelper::foreignKeyExists('students', 'students_classes_id_foreign')) {
                    $table->dropForeign(['classes_id']);
                }
                if (MigrateHelper::indexExists('students', 'students_classes_id_foreign')) {
                    $table->dropIndex('students_classes_id_foreign');
                }
                $table->dropColumn('classes_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('major_id')->nullable()->constrained('majors')->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->foreignId('classes_id')->nullable()->constrained('classes')->nullOnDelete();
        });
    }
};
