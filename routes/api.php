<?php

use App\Http\Controllers\API\AuthenticationController;
use App\Http\Controllers\API\InspectionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::post('/login', [AuthenticationController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/logout', [AuthenticationController::class, 'logout']);
    Route::get('/get/groups', [InspectionController::class, 'groups']);
    Route::post('/get/inspection/questions', [InspectionController::class, 'rotuineInspectionQuestions']);
    Route::get('/get/forklift', [InspectionController::class, 'getForklift']);
    Route::get('/get/all/company/forklifts', [InspectionController::class, 'getAllForklifts']);
    Route::get('/get/all/company/shifts', [InspectionController::class, 'getAllShifts']);
    Route::post('/inspection', [InspectionController::class, 'store']);
    Route::get('/profile', [AuthenticationController::class, 'profile']);
    Route::get('/dashboard', [AuthenticationController::class, 'dashboard']);
    Route::get('get/custom/inspections', [InspectionController::class, 'customInspections']);
    Route::get('get/custom/inspection/details/{id}', [InspectionController::class, 'customInspectionsDetails']);
    Route::post('store/custom/inspection/details', [InspectionController::class, 'storeCustomInspectionsDetails']);
    Route::post('update/fcm/token', [AuthenticationController::class, 'updateFcmToken']);
    
    
});
