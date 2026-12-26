<?php

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\HealthCheckController;
use App\Http\Controllers\Api\V1\ResponseExampleController;

Route::prefix("v1")->name('api.v1.')->group(function () :void {
    Route::get('/health',HealthCheckController::class)->name('health');

    Route::get('/examples/{id}',[ResponseExampleController::class,'show'])->whereNumber('id')->name('examples.show');
    Route::post('/examples',[ResponseExampleController::class,'store'])->name('examples.store');

});

// api/v1/health

