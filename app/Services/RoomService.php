<?php

namespace App\Services;

use App\Repositories\RoomRepository;

class RoomService extends BaseService 
{
    protected $repository;

    public function __construct(RoomRepository $repository)
    {
        $this->repository = $repository;
    }
}