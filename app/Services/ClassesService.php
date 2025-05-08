<?php

namespace App\Services;

use App\Repositories\ClassesRepository;

class ClassesService extends BaseService 
{
    protected $repository;

    public function __construct(ClassesRepository $repository)
    {
        $this->repository = $repository;
    }
}