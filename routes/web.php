<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use  App\Http\Controllers\TaskCommentController;
Route::get('/', function () {
    return redirect('/dashboard');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

      Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])
      ->name('comments.store');

    Route::resource('categories', CategoryController::class);

    Route::resource('tasks', TaskController::class);

});

require __DIR__.'/settings.php';