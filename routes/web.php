<?php

use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('teachers.index'));
Route::get('/professeurs', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/professeurs/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
Route::middleware('auth')->group(function () {
    Route::get('/professeurs/ma-fiche/creer', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/professeurs', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/professeurs/{teacher}/modifier', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/professeurs/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
});

require __DIR__.'/auth.php';
