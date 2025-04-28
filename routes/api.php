<?php

use App\Http\Controllers\Api\BatchController;
use App\Http\Controllers\Api\DepartmentController;
use Illuminate\Support\Facades\Route;

// Route::middleware("auth:sanctum")->group(function () {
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
//});
