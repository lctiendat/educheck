<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\SubjectOffer;
use App\Models\User;

class TeacherPolicy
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

    public function attendanceStudent(User $user, Schedule $schedule)
    {
        return $this->isTeacher($user) && $user->teacher->id == $schedule->subjectOffer->teacher_id;
    }

    public function giveScore(User $user, SubjectOffer $subjectOffer)
    {
        return $this->isTeacher($user) && $user->teacher->id == $subjectOffer->teacher_id;
    }

    public function getSubjectOffers(User $user)
    {
        return $this->isTeacher($user);
    }
}
