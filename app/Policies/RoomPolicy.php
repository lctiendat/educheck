<?php

namespace App\Policies;

use App\Models\User;

class RoomPolicy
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
}
