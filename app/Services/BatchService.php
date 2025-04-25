<?php

namespace App\Services;

use App\Repositories\BatchRepository;

class BatchService extends BaseService 
{
     protected $repository;
     public function __construct(BatchRepository $repository)
     {
         $this->repository = $repository;
     }
}