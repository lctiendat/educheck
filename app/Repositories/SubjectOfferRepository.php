<?php

namespace App\Repositories;

use App\Models\Schedule;
use App\Models\Student;
use App\Models\SubjectOffer;

class SubjectOfferRepository extends BaseRepository
{
    protected $studentModel;
    protected $scheduleModel;
    public function __construct(SubjectOffer $model, Student $studentModel, Schedule $scheduleModel)
    {
        parent::__construct($model);
        $this->studentModel = $studentModel;
        $this->scheduleModel = $scheduleModel;
    }

    /**
     * Summary of checkStudentOfScheduleSubjectOffer
     * @param mixed $studentId
     * @param mixed $scheduleId
     * @return bool
     */
    public function checkStudentOfScheduleSubjectOffer($studentId, $scheduleId)
    {
        $student = $this->studentModel->find($studentId);
        $subjectOffer = $this->scheduleModel->find($scheduleId)?->subjectOffer;
        return $student?->classes?->id == $subjectOffer?->classes_id;
    }

    /**
     * Summary of checkStudentOfSubjectOffer
     * @param mixed $studentId
     * @param mixed $subjectOfferId
     * @return bool
     */
    public function checkStudentOfSubjectOffer($studentId, $subjectOfferId)
    {
        $student = $this->studentModel->find($studentId);
        $subjectOffer = $this->model->find($subjectOfferId);
        return $student?->classes?->id == $subjectOffer?->classes_id;
    }
}
