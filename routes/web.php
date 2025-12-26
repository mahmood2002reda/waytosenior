<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgressDemoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/progress-demo', [ProgressDemoController::class, 'index']);
Route::get('/progress-start', [ProgressDemoController::class, 'start']);
