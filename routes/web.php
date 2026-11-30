<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountyController;
use App\Services\PostApi;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/users', function (PostApi $api) {
    return view('users', ['users' => $api->request('GET', '/users', 'users')]);
})->name('users.index');

Route::pattern('county', '[0-9]{1,18}');
Route::pattern('city', '[0-9]{1,18}');

Route::resource('counties', CountyController::class)->only(['index', 'show']);
Route::resource('cities', CityController::class)->only(['index', 'show']);

Route::middleware('api.token')->group(function () {
    Route::get('/counties/{county}/delete', [CountyController::class, 'confirmDelete'])->name('counties.delete');
    Route::get('/cities/{city}/delete', [CityController::class, 'confirmDelete'])->name('cities.delete');

    Route::resource('counties', CountyController::class)->except(['index', 'show']);
    Route::resource('cities', CityController::class)->except(['index', 'show']);
});
