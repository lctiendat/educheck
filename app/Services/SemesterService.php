<?php

namespace App\Services;

use App\Repositories\SemesterRepository;

class SemesterService extends BaseService 
{
    protected $repository;

    public function __construct(SemesterRepository $repository)
    {
        $this->repository = $repository;
    }
}