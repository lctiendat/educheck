<?php

namespace App\Services;

use App\Repositories\MajorRepository;

class MajorService extends BaseService 
{
    protected $repository;

    public function __construct(MajorRepository $repository)
    {
        $this->repository = $repository;
    }
}