<?php

namespace App\Services;

use App\Repositories\AttendanceRepository;

class AttendanceService extends BaseService 
{
    protected $repository;

    public function __construct(AttendanceRepository $repository)
    {
        $this->repository = $repository;
    }
}