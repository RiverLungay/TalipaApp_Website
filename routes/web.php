<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

/*
Route::get('/', function () {
    return view('welcome');
});
*/
Route::middleware('block_admin')->group(function () {
    Route::get('/', [UserController::class, 'showMenu'])->name('home');
    Route::get('/menu', [UserController::class,'showMenu'])->name('show.menu');
    Route::get('/view/{id}', [ProductController::class,'view'])->name('product.view');
});

Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::middleware('guest')->controller(AuthController::class)->group(function(){
    Route::get('/register','showRegister')->name('show.register');
    Route::get('/login','showLogin')->name('show.login');
    Route::post('/register','register')->name('register');
    Route::post('/login','login')->name('login');
});
Route::middleware(['auth', 'verified', 'is_user'])
    ->controller(UserController::class)
    ->group(function () {
        Route::get('/userOnly', 'userOnly')->name('user.only');
        Route::get('/sellView', 'sellView')->name('user.sellView');
        Route::get('/fastSearch', 'fastSearch')->name('user.fastSearch');
        Route::get('/fastSearchGroup', 'fastSearchGroup')->name('user.fastSearchGroup');
        Route::get('/user/info', 'info')->name('user.info');
    })
    
      ->controller(ProductController::class)
    ->group(function () {
        Route::get('/addItems', 'addItems')->name('product.addItems');
        Route::get('/editItems/{id}', 'editItems')->name('product.editItems');

        Route::post('/storeItems', 'storeItems')->name('product.storeItems');
        Route::post('/EditItems', 'EditItems')->name('product.EditItems');

        Route::put('/UpdateItems/{id}', 'UpdateItems')->name('product.UpdateItems');

        Route::put('/UpdateItemsImage/{id}', 'UpdateItemsImage')->name('product.UpdateItemsImage');

        Route::delete('/destroyItems/{id}', 'destroyItems')->name('product.destroyItems');
        
        
        
        Route::post('/save-recipe', 'saveRecipe');

    

        
    })

     ->controller(StoreController::class)
    ->group(function () {
       
         Route::get('/setUp', 'setUp')->name('store.setUp');
         Route::post('/saveStore', 'saveStore')->name('store.saveStore');
         Route::get('/store/edit', [StoreController::class, 'edit'])->name('store.edit');
        Route::put('/store/update', [StoreController::class, 'update'])->name('store.update');
        
    })
      ->controller(CartController::class)
    ->group(function () {
       
         Route::post('/cart/add', 'store')->name('cart.add');
         Route::get('/userCart', 'userCart')->name('cart.userCart');
         Route::post('/cart/update/{id}', 'update')->name('cart.update');
         
         Route::post('/cart/pickup/{id}', 'setPickUp')->name('cart.pickup');

         
         Route::delete('/cart/delete/{id}', 'destroy')->name('cart.delete');
     
         
        Route::get('/seller/orders-page', 'sellerOrdersPage')->name('seller.orders.page');
        Route::post('/seller/orders/{id}/toggle', 'togglePrepared')->name('seller.orders.toggle');


       Route::post('/cart/cancel/{id}', 'cancelPickUp')->name('cart.cancel');
       
       Route::post('/seller/orders/{id}/received', 'markReceived')->name('seller.orders.received');

        
    });

Route::middleware(['auth', 'verified', 'is_admin'])
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/adminMenu', 'adminMenu')->name('admin.menu');
        
        
        Route::get('/userManage', 'userManage')->name('admin.userManage');
        Route::get('/userManage/{user}', 'updateUser')->name('admin.userManage.updateUser');
      
      
      Route::get('/storeManage', 'storeManage')->name('admin.storeManage');
      
      Route::patch('/storeManage/{store}/approve', 'toggleApprove')->name('admin.storeManage.approve');
      Route::patch('/storeManage/{store}/toggleOpen', 'toggleOpen')->name('admin.storeManage.toggleOpen');
      Route::get('/storeManage/{store}/map', 'viewMap')->name('admin.storeManage.viewMap');
      Route::patch('/storeManage/{store}/location', 'updateLocation')->name('admin.storeManage.updateLocation');
      
      
      //product
      Route::get('/productManage', 'productManage')->name('admin.productManage');
      Route::get('/productManage/{id}', 'productShow')->name('admin.productManage.show');
      Route::get('/productManage/{id}/edit', 'productEdit')->name('admin.productManage.edit');
      Route::put('/productManage/{id}', 'productUpdate')->name('admin.productManage.update');
      Route::delete('/productManage/{id}', 'productDestroy')->name('admin.productManage.delete');
      
      
    });
    
    
    Route::middleware(['auth', 'verified', 'is_user'])
    ->controller(RecipeController::class)
    ->group(function () {

      
        Route::get('/my-recipes', 'index')->name('recipes.index');

        Route::get('/my-recipes/search', 'search')->name('recipes.search');

        Route::post('/recipes/update/{id}', 'update')->name('recipes.update');

        Route::delete('/recipes/delete/{id}', 'delete')->name('recipes.delete');

    });

 
    
Route::get('/check-scheme', fn() => request()->getScheme());
Route::get('/test-openai-key', function() {
    // Returns the OpenAI key or a message if missing
    return env('OPENAI_API_KEY', 'KEY_NOT_FOUND');
});

Route::get('/clear-cache', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return 'Cache cleared';
});


Route::middleware('auth')->group(function () {

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('show.menu')->with('success','Email verified successfully!');
})->middleware(['signed'])->name('verification.verify');


Route::post('/email/verification-notification', function (Request $request) {

    $userId = $request->user()->id;
    $key = 'email-verification-cooldown:' . $userId;

    if (Cache::has($key)) {
        return back()->with('message', 'Please wait 1 minute before resending.');
    }

    $request->user()->sendEmailVerificationNotification();

    // lock for 60 seconds
    Cache::put($key, true, 60);

    return back()->with('message', 'Verification link sent!');
})->middleware(['throttle:6,1'])->name('verification.send');
});


Route::get('/verify-email/{id}/{hash}', function ($id, $hash) {

    $user = \App\Models\User::findOrFail($id);

    if (!hash_equals(sha1($user->getEmailForVerification()), $hash)) {
        abort(403);
    }

    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return view('verified');

})->name('verification.verify');

