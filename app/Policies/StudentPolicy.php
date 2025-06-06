<?php

namespace App\Policies;

use App\Models\User;

class StudentPolicy
extends BasePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function index(User $user)
    {
        return $this->isAdmin($user);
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

    public function attendance(User $user)
    {
        return $this->isStudent($user);
    }

    public function import(User $user) {
        return $this->isAdmin($user);
    }
}
