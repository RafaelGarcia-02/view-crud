<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('courses',CourseController::class);
Route::apiResource('students',StudentController::class);

// añadimos rutas extras 
Route::get('courses/{id}/students',[CourseController::class, 'students']);


// nuevo para examen
Route::patch('students/{id}',[StudentController::class,'desvincular']);