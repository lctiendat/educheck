<?php

namespace App\Policies;

use App\Models\Schedule;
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
        return $this->isAdmin($user) || $this->isTeacher($user);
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

    public function createQrCode(User $user, Schedule $schedule)
    {
        return $this->isTeacher($user) && $user->teacher->id == $schedule->subjectOffer->teacher_id;
    }

    public function getStudents(User $user, Schedule $schedule)
    {
        return $this->isAdmin($user) || $this->isTeacher($user) && $user->teacher->id == $schedule->subjectOffer->teacher_id;
    }

    public function checkAvailable(User $user)
    {
        return $this->isAdmin($user);
    }

    public function getPeriodsAvailable(User $user)
    {
        return $this->isAdmin($user);
    }

    public function getTeachingToday(User $user)
    {
        return $this->isTeacher($user);
    }
}
