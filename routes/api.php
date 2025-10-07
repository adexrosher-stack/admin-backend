<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerPost;
use App\Http\Controllers\FacultyController;


Route::get('/posts', [ControllerPost::class, 'index']);
Route::get('/posts/category/{category}', [ControllerPost::class, 'getByCategory']);
Route::post('/posts', [ControllerPost::class, 'store']);
Route::put('/posts/{id}', [ControllerPost::class, 'update']);
Route::delete('/posts/{id}', [ControllerPost::class, 'destroy']);


Route::get('/faculties', [FacultyController::class, 'index']);
Route::post('/faculties', [FacultyController::class, 'store']);
Route::put('/faculties/{id}', [FacultyController::class, 'update']);
Route::delete('/faculties/{id}', [FacultyController::class, 'destroy']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
