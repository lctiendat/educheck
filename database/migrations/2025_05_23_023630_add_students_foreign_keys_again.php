<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('major_id')->nullable()->after('id')->constrained('majors')->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->after('major_id')->constrained('batches')->nullOnDelete();
            $table->foreignId('classes_id')->nullable()->after('batch_id')->constrained('classes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['major_id']);
            $table->dropColumn('major_id');

            $table->dropForeign(['batch_id']);
            $table->dropColumn('batch_id');

            $table->dropForeign(['classes_id']);
            $table->dropColumn('classes_id');
        });
    }
};
