<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/posts/{id}', [PostController::class, 'show']);

Route::get('/users/{name}', [UserController::class, 'show']);

Route::get('/users/{surname}/{name}', [UserController::class, 'sur']);

<<<<<<< HEAD
<<<<<<< HEAD
Route::get('/show', [PostController::class, 'show']);
=======
Route::get('/post', [PostController::class, 'show']);
=======
Route::get('/posts1', [PostController::class, 'show']);
>>>>>>> lab-5

Route::get('/post', [PostController::class, 'year']);

<<<<<<< HEAD
>>>>>>> lab-5
=======
Route::get('/post/{year?}/{month?}/{day?}', [PostController::class, 'year']);

Route::get('/zad12', [PostController::class, 'zad12']);
>>>>>>> lab-5
