<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DiplomaController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\AcademicAreaController;
use App\Http\Controllers\GlobalSearchController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// DIPLOMAS
Route::prefix('diplomas')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('diplomas')->group(function () {
    Route::get('/', [DiplomaController::class, 'index']);
    Route::get('/archived', [DiplomaController::class, 'allArchived']);
    Route::get('/paginated', [DiplomaController::class, 'indexPaginated']);       // GET /api/diplomas/paginated
    Route::get('/{id}', [DiplomaController::class, 'show']);                      // GET /api/diplomas/{id}
    Route::get('/{id}/versions', [DiplomaController::class, 'version']);          // GET /api/diplomas/{id}/versions
    Route::get('/{id}/resource', [DiplomaController::class, 'streamResource']);   // Muestra las fotos
    
    Route::post('/', [DiplomaController::class, 'store']);                        // POST /api/diplomas
    
    Route::put('/{id}', [DiplomaController::class, 'update']);                    // PUT /api/diplomas/{id}
    Route::patch('/{id}/status', [DiplomaController::class, 'updateStatus']);     // PATCH /api/diplomas/{id}/status
    
    Route::delete('/{id}', [DiplomaController::class, 'destroy']);                // DELETE /api/diplomas/{id}
});


// CURSOS
Route::prefix('courses')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('courses')->group(function () {
    Route::get('/', [CourseController::class, 'index']);
    Route::get('/archived', [CourseController::class, 'allArchived']);
    Route::get('/paginated', [CourseController::class, 'indexPaginated']);
    Route::get('/{id}', [CourseController::class, 'show']);
    Route::get('/{id}/references', [CourseController::class, 'references']); 
    Route::get('/{id}/resource', [CourseController::class, 'streamResource']); // GET /api/courses/{id}/resource
    Route::get('/{id}/versions', [CourseController::class, 'version']); // GET /api/courses/{id}/versions
    
    Route::post('/', [CourseController::class, 'store']);
    
    Route::put('/{id}', [CourseController::class, 'update']);
    Route::patch('/{id}/status', [CourseController::class, 'updateStatus']);      // PATCH /api/courses/{id}/status
    
    Route::delete('/{id}', [CourseController::class, 'destroy']);
});


// MODULOS
Route::prefix('modules')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {  
//Route::prefix('modules')->group(function () { 
    Route::get('/', [ModuleController::class, 'index']);
    Route::get('/archived', [ModuleController::class, 'allArchived']);
    Route::get('/paginated', [ModuleController::class, 'indexPaginated']);
    Route::get('/{id}', [ModuleController::class, 'show']);        // GET /api/modules/{id}
    Route::get('/{id}/versions', [ModuleController::class, 'version']); // GET /api/modules/{id}/versions
    Route::get('/{id}/references', [ModuleController::class, 'references']); // GET /api/modules/{id}/references
    Route::get('/{id}/resource', [ModuleController::class, 'streamResource']); // GET /api/modules/{id}/resource
    
    Route::post('/', [ModuleController::class, 'store']);          // POST /api/modules
    
    Route::put('/{id}', [ModuleController::class, 'update']);      // PUT /api/modules/{id}
    Route::patch('/{id}/status', [ModuleController::class, 'updateStatus']);  // PATCH /api/modules/{id}/status
    
    Route::delete('/{id}', [ModuleController::class, 'destroy']);  // DELETE /api/modules/{id}
});


// MATERIALES
Route::prefix('materials')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('materials')->group(function () {
    Route::get('/', [MaterialController::class, 'index']);
    Route::get('/paginated', [MaterialController::class, 'indexPaginated']);      // GET /api/materials/paginated
    Route::get('/{id}', [MaterialController::class, 'show']);                     // GET /api/materials/{id}
    Route::get('/{id}/references', [MaterialController::class, 'references']);    // GET /api/materials/{id}/references
    Route::get('/{id}/resource', [MaterialController::class, 'streamResource']);
    
    Route::post('/', [MaterialController::class, 'store']);                       // POST /api/materials                    // POST /api/materials
    Route::post('/verify-urls', [MaterialController::class, 'verifyUrls']);       // POST /api/verify-urls
    
    Route::put('/{id}', [MaterialController::class, 'update']);                   // PUT /api/materials/{id}              // PATCH /api/materials/{id}
    
    Route::delete('/{id}', [MaterialController::class, 'destroy']);               // DELETE /api/materials/{id}                // PATCH /api/materials/{id}             // DELETE /api/materials/{id}

});

// AUTORES
Route::prefix('authors')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('authors')->group(function () {
    Route::get('/', [AuthorController::class, 'index']);
    Route::get('/{id}', [AuthorController::class, 'show']);
    Route::get('/{id}/references', [AuthorController::class, 'references']);  // GET /api/authors/{id}/references
    
    Route::post('/', [AuthorController::class, 'store']);

    Route::put('/{id}', [AuthorController::class, 'update']);

    Route::delete('/{id}', [AuthorController::class, 'destroy']);
});
    


// TEMAS
Route::prefix('topics')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('topics')->group(function () {
    Route::get('/', [TopicController::class, 'index']);           // GET /api/topics
    Route::get('/{id}', [TopicController::class, 'show']);        // GET /api/topics/{id}
    Route::get('/{id}/references', [TopicController::class, 'references']);  // GET /api/topics/{id}/references
    
    Route::post('/', [TopicController::class, 'store']);          // POST /api/topics
    
    Route::put('/{id}', [TopicController::class, 'update']);      // PUT /api/topics/{id}
    
    Route::delete('/{id}', [TopicController::class, 'destroy']);  // DELETE /api/topics/{id}
});


// ÁREAS ACADEMICAS
Route::prefix('academic-areas')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('academic-areas')->group(function () {
    Route::get('/', [AcademicAreaController::class, 'index']);
    Route::get('/{id}', [AcademicAreaController::class, 'show']);
    Route::get('/{id}/references', [AcademicAreaController::class, 'references']);  // GET /api/academic-areas/{id}/references
    Route::get('areas-search', [AcademicAreaController::class, 'search']);
    
    Route::post('/', [AcademicAreaController::class, 'store']);
    
    Route::put('/{id}', [AcademicAreaController::class, 'update']);
    
    Route::delete('/{id}', [AcademicAreaController::class, 'destroy']);
});


// BUSQUEDA GLOBAL
Route::prefix('search')->middleware(['jwt.auth', 'rate.limit:30,1', 'input.validation'])->group(function () {
//Route::prefix('search')->group(function () {
    Route::get('/', [GlobalSearchController::class, 'search']); // Búsqueda completa con tsvector
    Route::get('/quick', [GlobalSearchController::class, 'quickSearch']); // Búsqueda rápida para autocomplete
    Route::get('/filter', [GlobalSearchController::class, 'filter']); // Filtros sin búsqueda de texto
});

// AUTENTICACIÖN
Route::prefix('auth')->group(function () {
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->middleware('jwt.auth');
    //Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout']);
    Route::post('/refresh', [App\Http\Controllers\AuthController::class, 'refresh'])->middleware('jwt.auth');
    //Route::post('/refresh', [App\Http\Controllers\AuthController::class, 'refresh']);
    Route::get('/me', [App\Http\Controllers\AuthController::class, 'me'])->middleware('jwt.auth');
    //Route::get('/me', [App\Http\Controllers\AuthController::class, 'me']);
    Route::post('/change-password', [App\Http\Controllers\AuthController::class, 'changePassword'])->middleware('jwt.auth');
    //Route::post('/change-password', [App\Http\Controllers\AuthController::class, 'changePassword']);
});
