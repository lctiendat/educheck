<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class Model extends EloquentModel
{
    function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format("H:i:s d-m-Y");
    }
    function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->format("H:i:s d-m-Y");
    }
}
