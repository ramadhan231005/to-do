<?php

use App\Http\Controllers\TaskController;

// Jalur untuk mengirim data tugas baru (POST)
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
