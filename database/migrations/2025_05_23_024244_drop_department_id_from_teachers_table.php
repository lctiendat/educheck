<?php

use App\Helpers\MigrateHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            if (Schema::hasColumn('teachers', 'department_id')) {
                if (MigrateHelper::foreignKeyExists('teachers', 'teachers_department_id_foreign')) {
                    $table->dropForeign(['department_id']);
                }
                if (MigrateHelper::indexExists('teachers', 'teachers_department_id_foreign')) {
                    $table->dropIndex('teachers_department_id_foreign');
                }
                $table->dropColumn('department_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
        });
    }
};
