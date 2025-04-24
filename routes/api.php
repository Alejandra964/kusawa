<?php

use App\Http\Controllers\API\AuthenticationController;
use App\Http\Controllers\API\InspectionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\API\Technician\AuthenticationController as TechnicianAuthenticationController;
use App\Http\Controllers\API\Technician\MaintenanceController as TechnicianMaintenanceController;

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
Route::post('/technician/login', [TechnicianAuthenticationController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/logout', [AuthenticationController::class, 'logout']);
    Route::post('/get/groups', [InspectionController::class, 'groups']);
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
    Route::post('update/fcm/token', [AuthenticationController::class, 'updassteFcmToken']);
    
    Route::post('/post/query', [TechnicianMaintenanceController::class, 'postQuery']); 
    Route::get('get/post/query', [TechnicianMaintenanceController::class, 'getPostQuery']); 
});

//  Technicians Route
Route::middleware('auth:api')->prefix('technician')->group(function () {
    Route::get('/get/profile', [TechnicianAuthenticationController::class, 'profile']); 
    Route::post('/update/profile', [TechnicianAuthenticationController::class, 'updateProfile']); 
    Route::post('/update/password', [TechnicianAuthenticationController::class, 'updatePassword']); 
    Route::get('/logout', [TechnicianAuthenticationController::class, 'logout']);


    // Maintenance
    Route::post('/get/maintenance', [TechnicianMaintenanceController::class, 'get']); 
    Route::get('/get/pending/maintenance', [TechnicianMaintenanceController::class, 'getPending']); 
    Route::get('/get/complete/maintenance', [TechnicianMaintenanceController::class, 'getComplete']); 
    Route::post('/create/maintenance', [TechnicianMaintenanceController::class, 'create']); 
    Route::post('/update/maintenance', [TechnicianMaintenanceController::class, 'update']); 
    Route::post('/delete/maintenance', [TechnicianMaintenanceController::class, 'delete']); 
    Route::post('/get/last/completed/maintenance', [TechnicianMaintenanceController::class, 'getLastCompleted']); 
    Route::post('/complete/maintenance', [TechnicianMaintenanceController::class, 'complete']); 
    Route::post('/scan/forklift', [TechnicianMaintenanceController::class, 'scan']); 
});
