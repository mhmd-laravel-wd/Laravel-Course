<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\Posts\PostsController;




Route::post('/login', action: [AuthController::class, 'login']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('auth/reset-password', [AuthController::class, 'doResetPassword']);
Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
Route::post('auth/verify-email', [AuthController::class, 'doVerifyEmail']);

Route::middleware(['auth:sanctum'])->group(function () {

    /**Posts */
    Route::get('posts', [PostsController::class, 'index']);
    Route::get('posts/{id}', [PostsController::class, 'show']);
    Route::post('posts/{id}', [PostsController::class, 'edit']);
    Route::delete('posts/{id}', [PostsController::class, 'destroy']);
    Route::post('posts', [PostsController::class, 'store']);
    Route::post('/test/{sort}', [PostsController::class, 'sort']);

    /**Roles */
    Route::post('/assing-role', [TestController::class, 'assingRole']);
    Route::get('roles', [RoleController::class, 'index']);
    Route::get('roles/{id}', [RoleController::class, 'show']);
    Route::patch('roles/{id}', [RoleController::class, 'edit']);
    Route::delete('roles/{id}', [RoleController::class, 'destroy']);
    Route::post('roles', [RoleController::class, 'store']);

    /**Test */
    Route::get('/test', [TestController::class, 'test']);

    /**Auth */
    Route::get('/logout', [AuthController::class, 'logout']);
});
