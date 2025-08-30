<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',[AuthController::class,'index']) ->name('welcome');
Route::post('/',[AuthController::class,'checkuser'] )->name('login');
// =================================================================

Route::get('/register',[AuthController::class,'register']) ->name('auth.register');
Route::post('/register',[AuthController::class,'storeuser'] )->name('user.store');





Route::get('/users',[Controller::class,'showusers']) ->name('users.show');
Route::get('/users/{id}',[Controller::class,'showsingleuser']) ->name('singleuser.show');


Route::get('/users/{id}/edit',[AuthController::class,'edituser']) ->name('users.edit');
Route::put('/users/{id}',[AuthController::class,'UpdateUser'] )->name('users.update');
Route::delete('/users/{id}',[Controller::class,'destroy']) ->name('users.destroy');