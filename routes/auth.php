<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auther\AutherController;

Route::prefix('course')->group(function () {
    Route::get('authers', [AutherController::class, 'getAll']); //index
    Route::get('auther/{id}', [AutherController::class, 'getOne']); //show
    Route::post('auther', [AutherController::class, 'create']); //store
    Route::patch('auther/{id}', [AutherController::class, 'edit']); //update
    Route::delete('auther/{id}', [AutherController::class, 'delete']); //destroy

});
