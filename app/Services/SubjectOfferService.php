<?php

namespace App\Services;

use App\Repositories\SubjectOfferRepository;
use App\Traits\DateTrait;

class SubjectOfferService extends BaseService
{
    use DateTrait;
    protected $repository;

    public function __construct(SubjectOfferRepository $repository)
    {
        parent::__construct($repository);
        $this->repository = $repository;
    }
}
