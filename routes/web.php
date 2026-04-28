<?php

use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\ExternalPostWebController;
use App\Http\Controllers\Web\TaskWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('tasks.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthWebController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthWebController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');
    Route::get('/tasks', [TaskWebController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskWebController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskWebController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}/edit', [TaskWebController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskWebController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskWebController::class, 'destroy'])->name('tasks.destroy');
    Route::get('/external-posts', [ExternalPostWebController::class, 'index'])->name('external.posts');
});
