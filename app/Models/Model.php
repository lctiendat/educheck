<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Laravel\Scout\Searchable;

class Model extends EloquentModel
{
    use Searchable;

    function toSearchableArray()
    {
        return $this->toArray();
    }

    function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->toIso8601String();
    }
    function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->toIso8601String();
    }
}
