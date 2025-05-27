<?php

namespace App\Repositories;

use App\Models\Classes;
use App\Models\Student;

class ClassesRepository extends BaseRepository
{
    protected $studentModel;
    public function __construct(Classes $model, Student $studentModel)
    {
        parent::__construct($model);
        $this->studentModel = $studentModel;
    }

    /**
     * Summary of searchStudents
     * @param mixed $query
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchStudents($query)
    {
        $builder = $this->studentModel::search('*');
        if (!empty($query)) {
            $builder = $this->studentModel::search($query);
        }
        $builder->where('has_class', false);
        return $builder->take(10000)->paginate(10000);
    }
}
