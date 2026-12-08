<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController,CategoryController,DestinationController,ProviderController,AdventureProgramController,BookingController};

Route::prefix('auth')->group(function(){Route::post('/register',[AuthController::class,'register']);Route::post('/login',[AuthController::class,'login']);});
// Read endpoints are public so the ExploreHub catalogue can load its content.
Route::get('/categories',[CategoryController::class,'index']); Route::get('/categories/{id}',[CategoryController::class,'show']);
Route::get('/destinations',[DestinationController::class,'index']); Route::get('/destinations/{id}',[DestinationController::class,'show']);
Route::get('/providers',[ProviderController::class,'index']); Route::get('/providers/{id}',[ProviderController::class,'show']);
Route::get('/adventure-programs',[AdventureProgramController::class,'index']); Route::get('/adventure-programs/{id}',[AdventureProgramController::class,'show']);
Route::middleware('jwt')->group(function(){
 Route::get('/auth/me',[AuthController::class,'me']); Route::post('/auth/logout',[AuthController::class,'logout']);
 Route::apiResource('categories',CategoryController::class)->except(['index','show']);
 Route::apiResource('destinations',DestinationController::class)->except(['index','show']);
 Route::apiResource('providers',ProviderController::class)->except(['index','show']);
 Route::apiResource('adventure-programs',AdventureProgramController::class)->except(['index','show']);
 Route::apiResource('bookings',BookingController::class);
});
