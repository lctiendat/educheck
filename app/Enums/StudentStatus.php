<?php

namespace App\Enums;

enum StudentStatus: int
{
    case ACTIVE = 0;
    case GRADUATED = 1;
    case DROPPED_OUT = 2;
    case EXPELLED = 3;
    case SUSPENDED = 4;
}

