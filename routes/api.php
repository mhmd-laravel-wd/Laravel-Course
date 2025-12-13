<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Posts\PostsController;

Route::get('posts', [PostsController::class, 'index']);
Route::get('posts/{id}', [PostsController::class, 'show']);
Route::post('posts/{id}', [PostsController::class, 'edit']);
Route::delete('posts/{id}', [PostsController::class, 'destroy']);
Route::post('posts', [PostsController::class, 'store']);
Route::post('/test/{sort}', [PostsController::class, 'sort']);
Route::get('/test', [TestController::class,'test']);
Route::post('/login', [AuthController::class,'login']);


