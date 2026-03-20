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

Route::get('/posts1', [PostController::class, 'show']);

Route::get('/post', [PostController::class, 'year']);

Route::get('/post/{year?}/{month?}/{day?}', [PostController::class, 'year']);

Route::get('/zad12', [PostController::class, 'zad12']);
