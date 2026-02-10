<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/scan', [JobController::class, 'scan'])->name('jobs.scan');

Route::resource('skills', SkillController::class)->only(['index', 'store', 'destroy']);
Route::resource('sources', \App\Http\Controllers\JobSourceController::class)->only(['index', 'store', 'destroy']);
