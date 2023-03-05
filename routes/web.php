<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CompaniesController as AdminCompaniesController;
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



Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function(){
    Route::get('dashboard',[AdminDashboardController::class,'index']);
    Route::get('companies',[AdminCompaniesController::class,'index']);
    Route::post('register/comapny',[AdminCompaniesController::class,'register']);
    Route::get('get/company/{id}',[AdminCompaniesController::class,'get']);
    Route::post('update/company',[AdminCompaniesController::class,'update']);
});



?>