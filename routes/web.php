<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectServiceController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/projects');

// Maintenance master lists
Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('services', ServiceController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);

// Projects (one per customer job) + their Gantt
Route::resource('projects', ProjectController::class);
Route::post('projects/{project}/services', [ProjectServiceController::class, 'store'])->name('projects.services.store');
Route::patch('project-services/{projectService}', [ProjectServiceController::class, 'update'])->name('project-services.update');
Route::delete('project-services/{projectService}', [ProjectServiceController::class, 'destroy'])->name('project-services.destroy');
