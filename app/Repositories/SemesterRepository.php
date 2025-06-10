<?php

namespace App\Repositories;

use App\Models\Semester;

class SemesterRepository extends BaseRepository
{
    public function __construct(Semester $model)
    {
        parent::__construct($model);
    }

    /**
     * Summary of getSemesterByStudent
     * @param mixed $student
     */
    public function getSemesterByStudent($student)
    {
        if (empty($student->classes_id)) {
            return collect();
        }
        return $this->model::whereHas('subjectOffers', function ($query) use ($student) {
            $query->where('classes_id', $student->classes_id);
        })
            ->with([
                'subjectOffers' => function ($query) use ($student) {
                    $query->where('classes_id', $student->classes_id)
                        ->with([
                            'subject',
                            'scores' => function ($q) use ($student) {
                                $q->where('student_id', $student->id);
                            }
                        ]);
                }
            ])->get();
    }
}
