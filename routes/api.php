<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Provider1Controller;
use App\Http\Controllers\Api\V1\Provider2Controller;
use App\Http\Middleware\EnsureApiToken;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;

Route::prefix('v1')->middleware([EnsureApiToken::class . ':provider1'])->group(function () {
    Route::post('/provider1/employees', [Provider1Controller::class, 'store']);
});
Route::prefix('v1')->middleware([EnsureApiToken::class . ':provider2'])->group(function () {
    Route::post('/provider2/employees', [Provider2Controller::class, 'store']);
});