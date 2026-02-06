<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::resource('projects.tasks', ProjectTaskController::class)
    ->shallow()
    ->only(['index', 'show']);
