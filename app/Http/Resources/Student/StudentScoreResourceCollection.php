<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class StudentScoreResourceCollection extends ResourceCollection
{
    protected $subjectOffer;

    public function __construct($resource, $subjectOffer)
    {
        parent::__construct($resource);
        $this->subjectOffer = $subjectOffer;
    }

    public function toArray($request)
    {
        return $this->collection->map(function ($student) {
            return (new StudentScoreResource($student))
                ->withSubjectOffer($this->subjectOffer);
        })->all();
    }
}
