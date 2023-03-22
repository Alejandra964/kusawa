<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CompaniesController as AdminCompaniesController;
use App\Http\Controllers\Admin\UsersController as AdminUsersController;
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


Route::get('/',[LoginController::class,'index']);
Route::post('/login',[LoginController::class,'login']);
Route::get('/logout',[LoginController::class,'logout']);
Route::get('/admindash',function(){
  return view('user.dashboard');
});
Route::get('/usertable',function(){
  return view('user.usertables');
});



Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function(){
    Route::get('dashboard',[AdminDashboardController::class,'index']);
    Route::get('companies',[AdminCompaniesController::class,'index']);
    Route::post('register/company',[AdminCompaniesController::class,'register']);
    Route::get('get/company/{id}',[AdminCompaniesController::class,'get']);
    Route::post('update/company',[AdminCompaniesController::class,'update']);
    Route::put('company-status/{id}', [AdminCompaniesController::class, 'changeStatus']);



      Route::get('users',[AdminUsersController::class,'index']);
      Route::post('/create/user',[AdminUsersController::class,'create']);
      Route::get('/get/user/{id}',[AdminUsersController::class,'get']);
      Route::post('/update/user',[AdminUsersController::class,'update']);
      Route::get('/user/delete/{id}',[AdminUsersController::class,'delete']);
      Route::post('/change/password',[AdminUsersController::class,'change_password']);
      Route::put('user-status/{id}', [AdminUsersController::class, 'changeStatus']);
      Route::get('/profile/personal',[AdminUsersController::class,'profile']);
      Route::post('/profile/personal',[AdminUsersController::class,'profile']);
  


});



?>