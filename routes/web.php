<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScreenLabDarkController;
use App\Http\Controllers\ScheduleController;

// ROOT => langsung ke layar jadwal dark
Route::get('/', [ScreenLabDarkController::class, 'index'])->name('home');

// route screen khusus (opsional, tapi bagus untuk tombol)
Route::get('/screen-lab-dark', [ScreenLabDarkController::class, 'index'])
    ->name('screen.lab.dark');

// ADMIN CRUD (URL diawali /admin/schedules, nama route = schedules.*)
Route::prefix('admin')->group(function () {
    Route::resource('schedules', ScheduleController::class);
});
