<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Card\CardController;
use App\Http\Controllers\DeepSeek\chatDeepSeek;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\shop\ShopController;
use App\Http\Controllers\User\PasswordController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Wishlist\WishlistController;
use Illuminate\Support\Facades\Route;








/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('shop\details\{id}', [ShopController::class, 'details'])->name('shop.details');

Route::get('home/card', [CardController::class,'index'])->middleware('verified')->name('card.index');
Route::middleware(['auth','verified'])->prefix('home/card/')->name('card.')->group(function () {
    Route::post('store', [CardController::class,'store'])->name('store');
    Route::patch('update', [CardController::class,'update'])->name('update');
    Route::delete('deleteItem', [CardController::class,'delete_cart_item'])->name('deleteItem');
    Route::delete('destroy', [CardController::class,'destroy'])->name('destroy');
});

Route::middleware(['auth','verified'])->prefix('home/card/')->name('wishlist.')->group(function () {
    Route::get('getCartWishList', [WishlistController::class,'getWishlist'])->name('index');
    Route::post('addWishlist', [WishlistController::class,'addProductToWishlist'])->name('store');
    Route::get('getCartAndWishListCount', [WishlistController::class,'getCartAndWishListCount'])->name('getCartAndWishListCount');
    Route::delete('deleteWishlistItem', [WishlistController::class,'delete_cart_item'])->name('deleteItem');
    Route::delete('clearWishlist', [WishlistController::class,'clearWishlist'])->name('clearWishlist');
    Route::post('moveWishlistTOCart', [WishlistController::class,'moveWishlistTOCart'])->name('moveWishlistTOCart');
});

// Route::middleware(['auth','verified'])->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::middleware(['auth','verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('my-account', [UserController::class,'my_account'])->name('my-account');
    
});

Route::middleware(['guest'])->group(function () {

Route::get('passwordResetForm', [PasswordController::class,'index'])->name('passwordRequestForm');
Route::post('sendResetLink', [PasswordController::class,'sendResetLink'])->name('sendResetLink');
Route::get('reset_password/{token}', [PasswordController::class,'resetPasswordForm'])->name('resetPasswordForm');
Route::post('reset_password', [PasswordController::class,'resetPassword'])->name('resetPassword');
    
});

Route::middleware(['auth','checkIfAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('Dashbord', [AdminController::class,'dashboard'])->name('dashboard');
});

Route::get('chat',[chatDeepSeek::class, 'index'])->name('indexChat');
Route::post('chat/send', [chatDeepSeek::class, 'chat'])->name('sendChat');

require __DIR__.'/auth.php';
