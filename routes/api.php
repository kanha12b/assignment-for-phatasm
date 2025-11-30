<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->get('/get_user_info', function () {
    return auth()->user();
});



Route::middleware('auth:api')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    // Route::get('/products', [ProductController::class, 'index']); 
});


Route::middleware('auth:api')->group(function () {
    Route::post('/cart/add', [CartController::class, 'addToCart']);  
});






Route::get('/get-user-info', function (Request $request) {
    $user = auth('api')->user(); // using API guard

    if (!$user) {
        return response()->json([
            'message' => 'No token provided or invalid token.'
        ], 401);
    }

    return $user;
});
