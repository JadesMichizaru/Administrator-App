<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProductController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
//

Route::post('register', RegisterController::class);
Route::post('login', LoginController::class);

Route::group(['middleware' => 'auth:sanctum'], function() {

    // Users API
    Route::get('users', [UserController::class, 'index']);
    Route::put('users/update/{id}', [UserController::class, 'update']);
    Route::delete('users/logout/{id}', [UserController::class, 'logout']);

    // Companies API
    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies/store', [CompanyController::class, 'store']);
    Route::delete('companies/deactive/{id}', [CompanyController::class, 'deactive']);
    Route::post('companies/active/{id}', [CompanyController::class, 'active']);
    Route::put('companies/update/{id}', [CompanyController::class, 'update']);

    // Products API
    Route::get('products', [ProductController::class, 'index']);
    Route::post('products/store', [ProductController::class, 'store']);
    Route::put('products/edit', [ProductController::class, 'update']);
    Route::get('products/{gtin}', [ProductController::class, 'show']);
    Route::put('products/update/{id}', [ProductController::class, 'update']);

    // Reviews API
    Route::get('reviews', [ReviewController::class, 'index']);
    Route::get('reviews/{id}', [ReviewController::class, 'show']);
    Route::post('reviews/store', [ReviewController::class, 'store']);
    // Route::put('reviews/update', [ReviewController::class, 'update']);
});
