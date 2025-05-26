<?php

use App\Helpers\MigrateHelper;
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
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'batch_id')) {
                if (MigrateHelper::foreignKeyExists('students', 'students_batch_id_foreign')) {
                    $table->dropForeign(['batch_id']);
                }
                if (MigrateHelper::indexExists('students', 'students_batch_id_foreign')) {
                    $table->dropIndex('students_batch_id_foreign');
                }
                $table->dropColumn('batch_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
        });
    }
};
