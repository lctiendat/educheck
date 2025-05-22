<?php

namespace App\Services;

use App\Repositories\QrCodeRepository;

class QrCodeService extends BaseService 
{
    protected $repository;

    public function __construct(QrCodeRepository $repository)
    {
        $this->repository = $repository;
    }
}