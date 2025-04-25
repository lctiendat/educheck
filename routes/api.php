<?php

use App\Http\Controllers\Api\BatchController;
use Illuminate\Support\Facades\Route;

// Route::middleware("auth:sanctum")->group(function () {
    Route::prefix('batches')->group(function () {
        Route::get('/', [BatchController::class, 'index'])->name('batches.index');
        Route::post('/', [BatchController::class, 'create'])->name('batches.create');
        Route::get('/{batch}', [BatchController::class, 'show'])->name('batches.show');
        Route::put('/{batch}', [BatchController::class, 'update'])->name('batches.update');
        Route::delete('/{batch}', [BatchController::class, 'destroy'])->name('batches.destroy');
    });
//});
