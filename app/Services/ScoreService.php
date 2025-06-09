<?php

namespace App\Services;

use App\Repositories\ScoreRepository;

class ScoreService extends BaseService 
{
    protected $repository;

    public function __construct(ScoreRepository $repository)
    {
        $this->repository = $repository;
    }
}