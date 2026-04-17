<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OpenAIController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;

// Route::post('/ask', [OpenAIController::class, 'ask']);
// Route::post('/describe-image', [OpenAIController::class, 'describeImage']);
Route::post('/upload-image', [OpenAIController::class, 'describeUploadedImage']);

Route::post('/describe-dishImage', [OpenAIController::class, 'describeDishImage']);
Route::post('/describe-audio', [OpenAIController::class, 'describeUploadedAudio']);


Route::post('/describe-dish', [OpenAIController::class, 'describeDish']);
Route::post('/describe-dish-recipe', [OpenAIController::class, 'describeDishRecipe']);

Route::post('/describe-audioIngredients', [OpenAIController::class, 'describeAudioIngredients']);


Route::post('/registerApi', [AuthController::class, 'registerApi']);
Route::post('/loginApi', [AuthController::class, 'loginApi']);
Route::get('/user/info', [ApiController::class, 'info']);
Route::post('/resendVerification', [AuthController::class, 'resendVerification']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/list', function () {
        return \App\Models\User::all();
    });
    Route::get('/showMenu', [UserController::class, 'showMenuApi']);
    Route::get('/sellViewApi', [UserController::class, 'sellViewApi']);
    Route::post('/products', [ProductController::class, 'storeItemsApi']);
    Route::get('/getProduct/{id}', [ProductController::class, 'editItemsApi']);
    Route::post('/updateProduct/{id}', [ProductController::class, 'updateItemsApi']);
   Route::post('/updateAvailability/{id}', [ProductController::class, 'updateAvailability']);

    Route::delete('/deleteProduct/{id}', [ProductController::class, 'destroyItemsApi']);
    Route::post('/saveStore', [StoreController::class, 'saveStoreApi']);
    Route::post('/fastSearchApi', [ApiController::class, 'fastSearchApi']);
    Route::post('/describeUploadedImage_droid', [ApiController::class, 'describeUploadedImage_droid']);
    Route::post('/describeUploadedImageDish_droid', [ApiController::class, 'describeUploadedImageDish_droid']);
    
    Route::post('/describeUploadedAudio_droid', [ApiController::class, 'describeUploadedAudio_droid']);
    Route::post('/describeDish_droid', [ApiController::class, 'describeDish_droid']);
    Route::post('/storeCart_droid', [ApiController::class, 'storeCart_droid']);
    Route::patch('/cart/{id}/pickup', [ApiController::class, 'setPickUpApi']);

    Route::get('/userCart_droid', [ApiController::class, 'userCart_droid']);
    Route::post('/updateCart_droid/{id}', [ApiController::class, 'updateCart_droid']);

    Route::delete('/deleteCart_droid/{id}', [ApiController::class, 'deleteCart_droid']);
    
    Route::post('/deleteCart_droid/{id}', [ApiController::class, 'deleteCart_droid']);
    
 
    Route::post('/cart/cancel-droid/{id}', [ApiController::class, 'cancelPickUp_droid']);
    
    
    Route::get('/showStore', [ApiController::class, 'showStore']);
    Route::put('/updateStore', [ApiController::class, 'updateStore']);
    
    
    Route::get('/seller/orders', [CartController::class, 'sellerOrders']);
    Route::post('/seller/orders/{id}/prepare', [CartController::class, 'markPrepared']);
    Route::post('/seller/orders/{id}/unprepare', [CartController::class, 'markUnprepared']);
    Route::post('/cart/received/{id}', [CartController::class, 'markReceivedApi']);
    



});
