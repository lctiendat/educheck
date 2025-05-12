<?php

namespace App\Services;

use App\Repositories\SubjectOfferRepository;

class SubjectOfferService extends BaseService
{
    protected $repository;

    public function __construct(SubjectOfferRepository $repository)
    {
        $this->repository = $repository;
    }
}
