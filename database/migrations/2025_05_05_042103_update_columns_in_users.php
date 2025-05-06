<?php

use App\Enums\GenderEnum;
use App\Enums\RoleEnum;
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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'name')) {
                $table->dropColumn('name');
            }
            $table->tinyInteger('role')->default(RoleEnum::STUDENT->value)->after('password')->comment('0: Admin, 1: Teacher, 2: Student');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable()->after('first_name');
            $table->tinyInteger('gender')->nullable()->comment('0: Male, 1: Female, 2: Other')->after('last_name');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->string('address')->nullable()->after('date_of_birth');
            $table->string('phone_number')->nullable()->after('address');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {});
    }
};
