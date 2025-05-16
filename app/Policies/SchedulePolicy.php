<?php

namespace App\Policies;

use App\Models\User;

class SchedulePolicy
extends BasePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function show(User $user)
    {
        return $this->isAdmin($user);
    }

    public function create(User $user)
    {
        return $this->isAdmin($user);
    }

    public function update(User $user)
    {
        return $this->isAdmin($user);
    }

    public function destroy(User $user)
    {
        return $this->isAdmin($user);
    }

    public function getScheduleOfMe(User $user)
    {
        return $this->isTeacher($user) || $this->isStudent($user);
    }
}
