<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AwadController;
use App\Http\Controllers\Welcome\WelcomeController;
use App\Http\Controllers\Auther\AutherController;
use GuzzleHttp\Middleware;

// Route::get('', [AwadController::class,'awad']);
// Route::get('/data', [AwadController::class,'requestWithgggData']);

/*
// Course 2
Route::get('get-welcome',[WelcomeController::class,'getWelcome']);
Route::get('get-welcome','App\Http\Controllers\Welcome\WelcomeController@getWelcome');
*/

// Route::group(['name'=>[],'namespace'=>[],'middleware'=>[],'prefix'=>[]], function () {
//
// });


// Route::prefix('course')->group(function () {
//     Route::get('authers', [AutherController::class, 'getAll']); //index
//     Route::get('auther/{id}', [AutherController::class, 'getOne']); //show
//     Route::post('auther', [AutherController::class, 'create']); //store
//     Route::patch('auther/{id}', [AutherController::class, 'edit']); //update
//     Route::delete('auther/{id}', [AutherController::class, 'delete']); //destroy

// });
