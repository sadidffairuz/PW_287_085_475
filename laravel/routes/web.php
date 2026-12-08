<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramPageController;
Route::get('/',[ProgramPageController::class,'index']);
Route::get('/programs',[ProgramPageController::class,'index']);
Route::view('/legacy','legacy');
