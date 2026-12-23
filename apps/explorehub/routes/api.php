<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ExploreHub — RESTful API Routes (Sprint 08 & Sprint 09)
|--------------------------------------------------------------------------
| Public Endpoint:
| - POST   /api/login          -> AuthController@login (menghasilkan JWT token)
|
| Protected Endpoints (wajib header Authorization: Bearer <token>):
| - GET    /api/me             -> AuthController@me
| - GET    /api/programs       -> ProgramController@index   (200 OK)
| - POST   /api/programs       -> ProgramController@store   (201 Created / 422)
| - GET    /api/programs/{id}  -> ProgramController@show    (200 OK / 404)
| - PUT    /api/programs/{id}  -> ProgramController@update  (200 OK / 404 / 422)
| - PATCH  /api/programs/{id}  -> ProgramController@update  (200 OK / 404 / 422)
| - DELETE /api/programs/{id}  -> ProgramController@destroy (200 OK / 404)
*/

// Task 01 (Week 11): JWT Login
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Task 02 (Week 11): Protected API dengan Middleware JWT
Route::middleware('jwt.auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::apiResource('programs', ProgramController::class)->whereNumber('program');
});
