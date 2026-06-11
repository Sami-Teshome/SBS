<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FavoriteController;
use App\Models\Ad;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('home', [
        'ads' => Ad::all()
    ]);
});

Route::get('/register', function () {
    return view('register');
});
Route::post('/register', [UserController::class, 'register']);


Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [UserController::class, 'login']);

Route::post('logout', [UserController::class, 'logout']);

Route::get('/profile', function () {
    return view('profile');
});
Route::post('/profile/update', [UserController::class, 'updateProfile']);
Route::post('/change/profilepic', [UserController::class, 'changeProfilePic']);

Route::get('/plaats_ad', [AdsController::class, 'create']);
Route::get('/category/{id}', [AdsController::class, 'category']);
Route::post('/ads', [AdsController::class, 'createAd']);
Route::get('/ads/create', [AdsController::class, 'create']);

Route::get('/detail_page/{id}', function ($id) {
    return view('detail_page', [
        'ad' => Ad::with('user')->findOrFail($id)
    ]);
});

Route::post('/favorites', [FavoriteController::class, 'favorite'])
 ->middleware('auth');

 Route::get('/search-products', [AdsController::class, 'search'])
 ->middleware('auth');
Route::get('/my_ads', [AdsController::class, 'myAds']);
Route::get('/favorite', [FavoriteController::class, 'ShowFav']);

 