<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Api\BatchController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\MajorController;
use App\Http\Controllers\API\RoomController;
use App\Http\Controllers\Api\SubjectController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware("auth:sanctum")->group(function () {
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
});
