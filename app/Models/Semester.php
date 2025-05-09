<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Semester extends Model
{

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'batch_id',
    ];

    function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
