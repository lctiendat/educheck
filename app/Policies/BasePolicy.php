<?php

namespace App\Policies;

use App\Enums\RoleEnum;
use App\Models\User;

class BasePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function isAdmin(User $user)
    {
        return $user->role == RoleEnum::ADMIN;
    }

    public function isTeacher(User $user)
    {
        return $user->role == RoleEnum::TEACHER;
    }

    public function isStudent(User $user)
    {
        return $user->role == RoleEnum::STUDENT;
    }
}
