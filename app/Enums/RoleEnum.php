<?php

namespace App\Enums;

enum RoleEnum: int
{
    case ADMIN = 0;
    case TEACHER = 1;
    case STUDENT = 2;
}
