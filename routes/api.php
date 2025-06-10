<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BatchController;
use App\Http\Controllers\API\ClassesController;
use App\Http\Controllers\API\DepartmentController;
use App\Http\Controllers\API\MajorController;
use App\Http\Controllers\API\RoomController;
use App\Http\Controllers\API\ScheduleController;
use App\Http\Controllers\API\SemesterController;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\SubjectController;
use App\Http\Controllers\API\SubjectOfferController;
use App\Http\Controllers\API\TeacherController;
use App\Http\Middleware\CheckTokenExpiry;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/refresh-token', [AuthController::class, 'refreshToken'])->name('refresh-token');

Route::middleware("auth:sanctum")->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/me', [AuthController::class, 'me'])->name('me');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('change-password');
    Route::get('/transcripts', [AuthController::class, 'getTranscripts'])->name('transcripts');
    Route::prefix('batches')->group(function () {
        Route::get('/', [BatchController::class, 'index'])->name('batches.index');
        Route::post('/', [BatchController::class, 'create'])->name('batches.create');
        Route::get('/{batch}', [BatchController::class, 'show'])->name('batches.show');
        Route::put('/{batch}', [BatchController::class, 'update'])->name('batches.update');
        Route::delete('/{batch}', [BatchController::class, 'destroy'])->name('batches.destroy');
    });

    Route::prefix('departments')->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('departments.index');
        Route::post('/', [DepartmentController::class, 'create'])->name('departments.create');
        Route::get('/{department}', [DepartmentController::class, 'show'])->name('departments.show');
        Route::put('/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
    });

    Route::prefix('majors')->group(function () {
        Route::get('/', [MajorController::class, 'index'])->name('majors.index');
        Route::post('/', [MajorController::class, 'create'])->name('majors.create');
        Route::get('/{major}', [MajorController::class, 'show'])->name('majors.show');
        Route::put('/{major}', [MajorController::class, 'update'])->name('majors.update');
        Route::delete('/{major}', [MajorController::class, 'destroy'])->name('majors.destroy');
    });

    Route::prefix('subjects')->group(function () {
        Route::get('/', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('/', [SubjectController::class, 'create'])->name('subjects.create');
        Route::get('/{subject}', [SubjectController::class, 'show'])->name('subjects.show');
        Route::put('/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
    });

    Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');

    Route::prefix('teachers')->group(function () {
        Route::get('/subject-offers', [TeacherController::class, 'getSubjectOffers'])->name('teachers.get-subject-offers');
        Route::get('/', [TeacherController::class, 'index'])->name('teachers.index');
        Route::post('/', [TeacherController::class, 'create'])->name('teachers.create');
        Route::get('/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
        Route::put('/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
        Route::post('/{schedule}/student/{student}', [TeacherController::class, 'attendanceStudent'])->name('teachers.attendance-student');
        Route::post('/subject-offer/{subjectOffer}/student/{student}', [TeacherController::class, 'giveScore'])->name('teachers.give-score');
    });

    Route::prefix('schedules')->group(function () {
        Route::post('/check-available', [ScheduleController::class, 'checkAvailable'])->name('schedules.check-available');
        Route::get('/periods-available', [ScheduleController::class, 'getPeriodsAvailable'])->name('schedules.get-periods-available');
        Route::get('/teaching-today', [ScheduleController::class, 'getTeachingToday'])->name('schedules.get-teaching-today');
        Route::get('/me', [ScheduleController::class, 'getScheduleOfMe'])->name('schedule.get-of-me');
        Route::post('/{subjectOffer}', [ScheduleController::class, 'create'])->name('schedules.create');
        Route::get('/{schedule}', [ScheduleController::class, 'show'])->name('schedules.show');
        Route::put('/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/{schedule}/qr-code', [ScheduleController::class, 'createQrCode'])->name('schedules.qr-codes.create');
        Route::get('/{schedule}/students', [ScheduleController::class, 'getStudents'])->name('schedules.students');
    });

    Route::prefix('students')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('students.index');
        Route::post('/', [StudentController::class, 'create'])->name('students.create');
        Route::get('/{student}', [StudentController::class, 'show'])->name('students.show');
        Route::put('/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::post('/attendance', [StudentController::class, 'attendance'])->name('students.attendance');
        Route::post('/import', [StudentController::class, 'import'])->name('students.import');
    });

    Route::prefix('classes')->group(function () {
        Route::get('/', [ClassesController::class, 'index'])->name('classes.index');
        Route::post('/', [ClassesController::class, 'create'])->name('classes.create');
        Route::get('/{class}', [ClassesController::class, 'show'])->name('classes.show');
        Route::put('/{class}', [ClassesController::class, 'update'])->name('classes.update');
        Route::delete('/{class}', [ClassesController::class, 'destroy'])->name('classes.destroy');
        Route::get('/{class}/students', [ClassesController::class, 'getStudents'])->name('classes.students');
        Route::post('/{class}/students', [ClassesController::class, 'addStudents'])->name('classes.add-students');
        Route::get('/students/search', [ClassesController::class, 'searchStudents'])->name('classes.search-students');
    });

    Route::prefix('semesters')->group(function () {
        Route::get('/', [SemesterController::class, 'index'])->name('semesters.index');
        Route::post('/', [SemesterController::class, 'create'])->name('semesters.create');
        Route::get('/{semester}', [SemesterController::class, 'show'])->name('semesters.show');
        Route::put('/{semester}', [SemesterController::class, 'update'])->name('semesters.update');
        Route::delete('/{semester}', [SemesterController::class, 'destroy'])->name('semesters.destroy');
    });

    Route::prefix('subject-offers')->group(function () {
        Route::get('/{subjectOffer}/students', [SubjectOfferController::class, 'students'])->name('subjects-offers.students');
        Route::get('/{subjectOffer}/schedules', [SubjectOfferController::class, 'schedules'])->name('subjects-offers.schedules');
        Route::get('/', [SubjectOfferController::class, 'index'])->name('subjects-offers.index');
        Route::post('/', [SubjectOfferController::class, 'create'])->name('subjects-offers.create');
        Route::get('/{subjectOffer}', [SubjectOfferController::class, 'show'])->name('subjects-offers.show');
        Route::put('/{subjectOffer}', [SubjectOfferController::class, 'update'])->name('subjects-offers.update');
        Route::delete('/{subjectOffer}', [SubjectOfferController::class, 'destroy'])->name('subjects-offers.destroy');
    });
})->middleware(CheckTokenExpiry::class);
