<?php

use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

const DATA_NOT_FOUND_MESSAGE = 'Data not found.';
const INTERNAL_SERVER_ERROR_MESSAGE = 'Internal server error.';
const UNAUTHORIZED_MESSAGE = 'Unauthorized.';
const INVALID_CREDENTIALS_MESSAGE = 'Invalid credentials.';
const TOKEN_EXPIRED_MESSAGE = 'Token expired.';
const SCHEDULE_EXIST_MESSAGE = 'Schedule already exists for this room on the selected date and time.';

function getStatusCode(Throwable $exception): int
{
    if ($exception instanceof HttpException) {
        return $exception->getStatusCode();
    } elseif ($exception instanceof ValidationException) {
        return 422;
    } elseif ($exception instanceof AuthenticationException) {
        return 401;
    } elseif ($exception instanceof NotFoundHttpException) {
        return 404;
    }
    return 500;
}
