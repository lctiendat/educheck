<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class Model extends EloquentModel
{
    protected $dateFormat = 'Y-m-d H:i:s';

    protected function asDateTime($value)
    {
        if (empty($value)) {
            return $value;
        }

        $date = parent::asDateTime($value);

        $fieldName = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3)[2]['args'][0] ?? null;

        if ($fieldName && isset($this->casts[$fieldName])) {
            $castType = $this->casts[$fieldName];
            if ($castType === 'date') {
                return $date->format('Y-m-d');
            } elseif ($castType === 'datetime') {
                return $date->format('Y-m-d H:i:s');
            }
        }
        return $date->format('Y-m-d H:i:s');
    }
}
