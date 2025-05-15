<?php

namespace App\Policies;

use App\Models\User;

class SubjectOfferPolicy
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

    public function showSchedulesBySubjectOffer(User $user)
    {
        return $this->isAdmin($user);
    }

    public function getOfTeacher(User $user)
    {
        return $this->isTeacher($user);
    }
}
