<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/events/lamaran', [EventController::class, 'lamaran'])->name('events.lamaran');
    Route::post('/events/{event}/expenses', [EventController::class, 'storeExpense'])->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [EventController::class, 'editExpense'])->name('expenses.edit');
    Route::put('/expenses/{expense}', [EventController::class, 'updateExpense'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [EventController::class, 'destroyExpense'])->name('expenses.destroy');
    Route::get('/events/pernikahan', [EventController::class, 'pernikahan'])->name('events.pernikahan');
    Route::get('/summary', [EventController::class, 'summary'])->name('summary');
    // Routes untuk To-Do List
    Route::post('/events/{event}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    // Route untuk Edit Data Event (Budget, Tanggal, dll)
    Route::get('/events/{event}/settings', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}/settings', [EventController::class, 'update'])->name('events.update');
    Route::post('/categories', [EventController::class, 'storeCategory'])->name('categories.store');
    // Nanti tambah route nikahan di sini
});

require __DIR__.'/auth.php';
