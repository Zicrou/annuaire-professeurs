<?php

use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/professeurs');
Route::resource('professeurs', TeacherController::class)->only(['index', 'create', 'store', 'show'])->parameters(['professeurs' => 'teacher'])->names('teachers');
