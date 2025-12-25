<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jobs/share', [JobController::class, 'share'])->name('jobs.share');
Route::get('/jobs/saved', [JobController::class, 'saved'])->name('jobs.saved');
Route::resource('jobs', JobController::class)->names('jobs');

