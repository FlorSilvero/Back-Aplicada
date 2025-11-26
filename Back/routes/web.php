<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiplomaController;
use App\Http\Controllers\AcademicAreaController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ModuleController;

Route::get('/', fn () => view('home.index'));
Route::get('/diplomatura', fn () => view('layouts.componente_diplomatura'));

// Recursos “web” (si usás Blade para esto; si no, podrías moverlos a API también)
Route::resource('diplomas', DiplomaController::class);
Route::resource('academicArea', AcademicAreaController::class);
Route::resource('topics', TopicController::class);
Route::resource('courses', CourseController::class);
Route::resource('modules', ModuleController::class);
// 🔴 IMPORTANTE: NO declarar materials aquí si lo vas a manejar vía API
Route::resource('authors', AuthorController::class);
