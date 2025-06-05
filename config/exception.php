<?php

use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

const DATA_NOT_FOUND_MESSAGE = 'Data not found.';
const INTERNAL_SERVER_ERROR_MESSAGE = 'Internal server error.';
const UNAUTHORIZED_MESSAGE = 'Unauthorized.';
const INVALID_CREDENTIALS_MESSAGE = 'Email or password is invalid.';
const TOKEN_EXPIRED_MESSAGE = 'Token expired.';
const SCHEDULE_EXIST_MESSAGE = 'Schedule already exists for this room on the selected date and time.';
const ATTENDANCE_ERROR_MESSAGE = 'Attendance error.';
const INVALID_QR_CODE_MESSAGE = 'Invalid QR code.';
const ALREADY_ATTENDANCE_MESSAGE = 'You have already attended this class.';
const STUDENT_NOT_IN_CLASS_MESSAGE = 'You are not in this class.';
const TIME_NOT_AVAILABLE_MESSAGE = 'Time not available.';
const FORBIDDEN_MESSAGE = 'Forbidden. You do not have permission to access.';
const PASSWORD_MISMATCH_MESSAGE = 'The new password and confirmation password do not match.';
const CURRENT_PASSWORD_INVALID_MESSAGE = 'Current password is invalid.';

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
