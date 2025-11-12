<?php

use App\Modules\Post\Http\Controllers\API\V1\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/posts', [PostController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('/posts', PostController::class);
    });
});
