<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('users.index');
});

// Archived users page — keep this before the resource route
Route::get('/users/archived', [UserController::class, 'archived'])
    ->name('users.archived');

Route::patch('/users/{id}/restore', [UserController::class, 'restore'])
    ->name('users.restore');

Route::resource('users', UserController::class);

