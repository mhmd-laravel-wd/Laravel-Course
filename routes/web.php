<?php
use App\Http\Controllers\AwadController;
use Illuminate\Support\Facades\Route;

Route::get('', [AwadController::class,'awad']);
Route::get('/data', [AwadController::class,'requestWithgggData']);
