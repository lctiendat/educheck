<?php

namespace App\Repositories;

use App\Models\Classes;

class ClassesRepository extends BaseRepository
{
    public function __construct(Classes $model)
    {
        parent::__construct($model);
    }
}