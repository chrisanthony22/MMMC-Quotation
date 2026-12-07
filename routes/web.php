<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UomController;
use Illuminate\Support\Facades\Route;

// Guest routes (Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (Require login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('projects.index'));

    // Project service lines (add / update progress / remove)
    Route::post('/projects/{project}/services', [ProjectServiceController::class, 'store'])
        ->name('projects.services.store');
    Route::match(['put', 'patch'], '/project-services/{projectService}', [ProjectServiceController::class, 'update'])
        ->name('project-services.update');
    Route::delete('/project-services/{projectService}', [ProjectServiceController::class, 'destroy'])
        ->name('project-services.destroy');

    // Resources
    Route::resource('projects', ProjectController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('items', ItemController::class)->except(['show']);
    Route::resource('uoms', UomController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
});