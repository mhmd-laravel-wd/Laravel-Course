<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Posts\PostsController;
use App\Http\Controllers\Auther\AutherController;

Route::get('posts', [PostsController::class, 'index']);
Route::get('posts/{id}', [PostsController::class, 'show']);
Route::post('posts/{id}', [PostsController::class, 'edit']);
Route::delete('posts/{id}', [PostsController::class, 'destroy']);
Route::post('posts', [PostsController::class, 'store']);
Route::post('/test/{sort}', [PostsController::class, 'sort']);
