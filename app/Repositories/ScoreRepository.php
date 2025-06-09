<?php

namespace App\Repositories;

use App\Models\Score;

class ScoreRepository extends BaseRepository
{
    public function __construct(Score $model)
    {
        parent::__construct($model);
    }

    public function getScoreByStudentAndSubjectOffer($studentId, $subjectOfferId)
    {
        return $this->model
            ->where('student_id', $studentId)
            ->where('subject_offer_id', $subjectOfferId)
            ->first();
    }
}
