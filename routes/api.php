<?php

use App\Http\Controllers\Api\PublicApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/categories', [PublicApiController::class, 'categories']);
    Route::get('/resources', [PublicApiController::class, 'resources']);
    Route::get('/resources/{slug}', [PublicApiController::class, 'resource']);
    Route::get('/articles', [PublicApiController::class, 'articles']);
    Route::get('/articles/{slug}', [PublicApiController::class, 'article']);
    Route::get('/tools', [PublicApiController::class, 'tools']);
    Route::get('/tools/{slug}', [PublicApiController::class, 'tool']);
    Route::get('/comparisons', [PublicApiController::class, 'comparisons']);
    Route::get('/search', [PublicApiController::class, 'search']);
});
