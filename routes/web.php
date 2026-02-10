<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\CompanyController; // Added
use App\Http\Controllers\RecruiterController; // Added
use App\Http\Controllers\JobSourceController; // Added for consistency with new routes
use Illuminate\Support\Facades\Route;

Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/scan', [JobController::class, 'scan'])->name('jobs.scan');
Route::resource('jobs', JobController::class)->only(['edit', 'update', 'destroy']);

Route::resource('skills', SkillController::class)->only(['index', 'store', 'destroy']);
Route::resource('sources', JobSourceController::class)->only(['index', 'store', 'edit', 'update', 'destroy']); // Modified to use `JobSourceController::class` directly
Route::resource('companies', CompanyController::class)->only(['index', 'store', 'destroy']); // Added
Route::resource('recruiters', RecruiterController::class)->only(['index', 'store', 'destroy']); // Added
