<?php

namespace App\Repositories;

use App\Models\SubjectOffer;

class SubjectOfferRepository extends BaseRepository
{
    public function __construct(SubjectOffer $model)
    {
        parent::__construct($model);
    }
}