<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CompaniesController as AdminCompaniesController;
use App\Http\Controllers\Admin\UsersController as AdminUsersController;
use App\Http\Controllers\Admin\WarehouseController as AdminWarehouseController;
use App\Http\Controllers\Admin\DeviceController as AdminDeviceController;
use App\Http\Controllers\Admin\ForkliftController as AdminForkliftsController;
use App\Http\Controllers\Admin\ReportsController as AdminReportsController;
use App\Http\Controllers\Admin\MaintenanceController as AdminMaintenanceController;
use App\Http\Controllers\Admin\TrendsController as AdminTrendsController;
use App\Http\Controllers\Admin\StatsController as AdminStatsController;
use App\Http\Controllers\Admin\InspectionController as AdminInspectionController;
use App\Http\Controllers\Admin\PostQueryController as AdminPostQueryController;
use App\Http\Controllers\Admin\ShiftsController as AdminShiftsController;
use App\Http\Controllers\Admin\LimitsController as AdminLimitsController;
use App\Http\Controllers\Admin\ParameterController as AdminParameterController;
use App\Http\Controllers\Admin\WeightController as AdminWeightController;


// new controllers RealTime Admin
use App\Http\Controllers\Admin\RealTime\DashboardController as AdminRealTimeDashboardController;
use App\Http\Controllers\Admin\RealTime\MaintenanceController as AdminRealTimeMaintenanceController;
use App\Http\Controllers\Admin\RealTime\ReportController as AdminRealTimeReportController;

// new controllers Historical Admin
use App\Http\Controllers\Admin\Historical\DashboardController as AdminHistoricalDashboardController;
use App\Http\Controllers\Admin\Historical\TrendsController as AdminHistoricalTrendsController;
use App\Http\Controllers\Admin\Historical\ReportController as AdminHistoricalReportController;

// new controllers RealTime User
use App\Http\Controllers\User\RealTime\DashboardController as UserRealTimeDashboardController;
use App\Http\Controllers\User\RealTime\MaintenanceController as UserRealTimeMaintenanceController;
use App\Http\Controllers\User\RealTime\ReportController as UserRealTimeReportController;

// new controllers Historical User
use App\Http\Controllers\User\Historical\DashboardController as UserHistoricalDashboardController;
use App\Http\Controllers\User\Historical\TrendsController as UserHistoricalTrendsController;
use App\Http\Controllers\User\Historical\ReportController as UserHistoricalReportController;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\WarehouseController as UserWarehouseController;
use App\Http\Controllers\User\ForkliftController as UserForkliftsController;
use App\Http\Controllers\User\InspectionController as UserInspectionController;
use App\Http\Controllers\User\PostQueryController as UserPostQueryController;
use App\Http\Controllers\User\MaintenanceController as UserMaintenanceController;
use App\Http\Controllers\User\ReportsController as UserReportsController;
use App\Http\Controllers\User\TrendsController as UserTrendsController;
use App\Http\Controllers\User\StatsController as UserStatsController;
use App\Http\Controllers\User\ShiftsController as UserShiftsController;
use App\Http\Controllers\User\WeightController as UserWeightController;
use App\Http\Controllers\User\ParameterController as UserParameterController;
use App\Http\Controllers\User\LimitsController as UserLimitsController;
use App\Models\User;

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

Route::get('/', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/set/operator', [AdminHistoricalDashboardController::class, 'setOperatorId']);

Route::get('change/language', [AdminDashboardController::class, 'lang_change']);

Route::group(['prefix' => 'admin', 'middleware' => ['adminauth']], function () {
  Route::get('dashboard', [AdminDashboardController::class, 'index']);
  Route::get('/dashboard/fleet/utilization', [AdminDashboardController::class, 'fleetUtilization']);
  Route::get('/dashboard/fleet/inactivity/shift', [AdminDashboardController::class, 'inactivityShift']);
  Route::get('change/lang', [AdminDashboardController::class, 'lang_change'])->name('LangChange');
  Route::get('get/checklists/count', [AdminDashboardController::class, 'checklists']);
  Route::get('get/maintenances/count', [AdminDashboardController::class, 'maintenance']);
  Route::get('get/operators/count', [AdminDashboardController::class, 'operator']);
  Route::get('devices/status', [AdminDashboardController::class, 'status']);
  Route::get('devices/distance', [AdminDashboardController::class, 'distance']);
  Route::get('devices/shifts', [AdminDashboardController::class, 'shifts']);
  Route::get('devices/working/hours', [AdminDashboardController::class, 'working_hours']);
  Route::get('devices/alarms', [AdminDashboardController::class, 'alarms']);

  Route::get('companies', [AdminCompaniesController::class, 'index']);
  Route::post('register/company', [AdminCompaniesController::class, 'register']);
  Route::get('get/company/{id}', [AdminCompaniesController::class, 'get']);
  Route::post('update/company', [AdminCompaniesController::class, 'update']);
  Route::put('company-status/{id}', [AdminCompaniesController::class, 'changeStatus']);

  Route::get('company/overview/{id}', [AdminCompaniesController::class, 'overView']);
  Route::get('company/{id}/users', [AdminCompaniesController::class, 'companyUsers']);
  Route::get('company/{id}/warehouses', [AdminCompaniesController::class, 'companyWarehouses']);
  Route::get('company/{id}/forklifts', [AdminCompaniesController::class, 'companyForklifts']);

  Route::get('users', [AdminUsersController::class, 'index']);
  Route::post('/create/user', [AdminUsersController::class, 'create']);
  Route::get('/get/user/{id}', [AdminUsersController::class, 'get']);
  Route::post('/update/user', [AdminUsersController::class, 'update']);
  Route::get('/user/delete/{id}', [AdminUsersController::class, 'delete']);
  Route::post('/change/password', [AdminUsersController::class, 'change_password']);
  Route::post('/super/password', [AdminUsersController::class, 'change_super_password']);

  Route::put('user-status/{id}', [AdminUsersController::class, 'changeStatus']);

  Route::get('/profile/personal', [AdminUsersController::class, 'profile']);
  Route::post('/profile/personal', [AdminUsersController::class, 'profile']);

  Route::get('operators', [AdminUsersController::class, 'operators']);
  Route::post('/create/operator', [AdminUsersController::class, 'createOperator']);
  Route::post('/update/operator', [AdminUsersController::class, 'updateOperator']);
  Route::get('/get/company/shifts/{id}', [AdminShiftsController::class, 'companyShifts']);
  Route::post('/change/user/shift', [AdminUsersController::class, 'changeShift']);

  Route::get('maintenance/technician', [AdminUsersController::class, 'maintenanceTechnician']);
  Route::post('create/maintenance/technician', [AdminUsersController::class, 'createTechnician']);

  // Warehouse
  Route::get('/warehouses', [AdminWarehouseController::class, 'index']);
  Route::post('/create/warehouse', [AdminWarehouseController::class, 'create']);
  Route::get('/get/warehouse/{id}', [AdminWarehouseController::class, 'get']);
  Route::post('/update/warehouse', [AdminWarehouseController::class, 'update']);
  Route::get('/warehouse/delete/{id}', [AdminWarehouseController::class, 'delete']);
  Route::get('/get/company/warehouses/{id}', [AdminWarehouseController::class, 'compayWarehouses']);

  Route::get('/devices', [AdminDeviceController::class, 'index']);
  Route::post('/create/device', [AdminDeviceController::class, 'create']);
  Route::get('/get/device/{id}', [AdminDeviceController::class, 'get']);
  Route::post('/update/device', [AdminDeviceController::class, 'update']);
  Route::get('/device/delete/{id}', [AdminDeviceController::class, 'delete']);

  //Forklift
  Route::get('/forklifts', [AdminForkliftsController::class, 'index']);
  Route::post('/create/forklift', [AdminForkliftsController::class, 'create']);
  Route::get('/get/forklift/{id}', [AdminForkliftsController::class, 'get']);
  Route::post('/update/forklift', [AdminForkliftsController::class, 'update']);
  Route::get('/forklift/delete/{id}', [AdminForkliftsController::class, 'delete']);
  Route::get('/update/forklift/restriction/{forklift}/{status}', [AdminForkliftsController::class, 'updateRestriction']);
  Route::get('/get/company/operators/{id}', [AdminCompaniesController::class, 'companyOperators']);
  Route::put('/forklift-status/{id}', [AdminForkliftsController::class, 'changeStatus']);
  Route::get('/forklifts/positions', [AdminForkliftsController::class, 'positions']);
  Route::get('/device/position/{id}', [AdminForkliftsController::class, 'getPosiiton']);
  Route::post('/update/forklift/status', [AdminForkliftsController::class, 'changeAvailability']);
  Route::get('/forklift/maintenances/{id}', [AdminForkliftsController::class, 'allMaintenance']);


  //Inspections
  Route::get('/inspections', [AdminInspectionController::class, 'index']);
  Route::get('/inspection/details/{id}', [AdminInspectionController::class, 'details']);
  Route::get('/inspections/fuel', [AdminInspectionController::class, 'fuel']);
  Route::get('inspections/electric', [AdminInspectionController::class, 'electric']);
  Route::get('custom/inspections', [AdminInspectionController::class, 'customInspections']);
  Route::post('/create/custom/inspection/questions', [AdminInspectionController::class, 'storeCustomQuestions']);
  Route::get('custom/inspection/details/{id}', [AdminInspectionController::class, 'customInspectionDetails']);
  Route::get('/checklist/disable/{forklift}', [AdminInspectionController::class, 'disableChecklist']);

  //Inspection Groups
  Route::get('/inspections/groups', [AdminInspectionController::class, 'groups']);
  Route::post('/save/inspection/group', [AdminInspectionController::class, 'groupCreate']);
  Route::post('/update/inspection/group', [AdminInspectionController::class, 'groupUpdate']);
  Route::get('/edit/inspection/group/{id}', [AdminInspectionController::class, 'editGroup']);
  Route::get('/delete/inspection/group/{id}', [AdminInspectionController::class, 'deleteGroup']);
  Route::get('/get/inspection/question/{type}/{group}/{subgroup}', [AdminInspectionController::class, 'groupQuestions']);

  // post query 
  Route::get('/post/query', [AdminPostQueryController::class, 'postQuery']);
  Route::post('/update/post/query/check', [AdminPostQueryController::class, 'checkPostQuery']);
  Route::post('/save/operator/emails', [AdminPostQueryController::class, 'saveEmails']);

  // Real time (dashboard)
  // Route::get('operational/control', [AdminReportsController::class, 'control']);
  // Route::get('operational/maintenance', [AdminReportsController::class, 'maintenance']);
  // Route::get('operational/productivity', [AdminReportsController::class, 'productivity']);
  // Route::get('operational/security', [AdminReportsController::class, 'security']);
  // Route::get('documents/forklifts', [AdminReportsController::class, 'forklift']);
  // Route::get('documents/operator', [AdminReportsController::class, 'operator']);
  Route::get('scoring/forklifts', [AdminReportsController::class, 'forklift_scoring']);
  // Route::get('scoring/operator', [AdminReportsController::class, 'operator_scoring']);

  Route::get('operational/control', [AdminRealTimeDashboardController::class, 'operationControl']);
  Route::get('operational/maintenance', [AdminRealTimeDashboardController::class, 'operationMaintenance']);
  Route::get('operational/productivity', [AdminRealTimeDashboardController::class, 'operationalProductivity']);
  Route::get('operational/security', [AdminRealTimeDashboardController::class, 'operationalSecurity']);
  Route::get('documents/forklifts', [AdminRealTimeDashboardController::class, 'documentForklift']);
  Route::get('documents/operator', [AdminRealTimeDashboardController::class, 'documentOperator']);
  Route::get('documents/warehouse', [AdminRealTimeDashboardController::class, 'documentWarehouse']);
  Route::get('performance/forklifts', [AdminRealTimeDashboardController::class, 'performanceForklift']);
  Route::get('performance/operator', [AdminRealTimeDashboardController::class, 'performanceOperator']);
  Route::get('performance/warehouse', [AdminRealTimeDashboardController::class, 'performanceWarehouse']);
  Route::get('scoring/forklifts', [AdminRealTimeDashboardController::class, 'scoringForklift']);
  Route::get('scoring/operator', [AdminRealTimeDashboardController::class, 'scoringOperator']);
  Route::get('scoring/warehouse', [AdminRealTimeDashboardController::class, 'scoringWarehouse']);


  // historical dashboard
  Route::get('historical/performance/forklifts', [AdminHistoricalDashboardController::class, 'performanceForklift']);
  Route::get('historical/performance/operator', [AdminHistoricalDashboardController::class, 'performanceOperator']);
  Route::get('historical/performance/warehouse', [AdminHistoricalDashboardController::class, 'performanceWarehouse']);

  Route::get('historical/productivity/forklifts', [AdminHistoricalDashboardController::class, 'productivityForklift']);
  Route::get('historical/productivity/operator', [AdminHistoricalDashboardController::class, 'productivityOperator']);
  Route::get('historical/productivity/warehouse', [AdminHistoricalDashboardController::class, 'productivityWarehouse']);

  Route::get('historical/maintenance/forklifts', [AdminHistoricalDashboardController::class, 'maintenanceForklift']);
  Route::get('historical/maintenance/warehouse', [AdminHistoricalDashboardController::class, 'maintenanceWarehouse']);

  Route::get('historical/scoring/forklifts', [AdminHistoricalDashboardController::class, 'scoringForklift']);
  Route::get('historical/scoring/operator', [AdminHistoricalDashboardController::class, 'scoringOperator']);
  Route::get('historical/scoring/warehouse', [AdminHistoricalDashboardController::class, 'scoringWarehouse']);

  Route::get('/historical/inspections/fuel', [AdminHistoricalDashboardController::class, 'fuel']);
  Route::get('/historical/inspections/electric', [AdminHistoricalDashboardController::class, 'electric']);

  Route::post('get/maintenance/count', [AdminReportsController::class, 'maintenanceCount']);
  Route::get('immobilize/forklift/{id}/{type}', [AdminReportsController::class, 'immobilize']);
  Route::post('operational/productivity/utilization', [AdminReportsController::class, 'productivityUtilization']);
  Route::post('/get/operator/checklists', [AdminReportsController::class, 'getChecklists']);
  Route::get('scoring/scoring', [AdminReportsController::class, 'scoring_scoring']);

  Route::get('get/path', [AdminReportsController::class, 'getDevicePath']);
  Route::get('get/device/path/ignition', [AdminReportsController::class, 'getDevicePathIgnition']);

  Route::post('get/alarms', [AdminReportsController::class, 'getAlarms']);
  Route::post('get/maintenance/alarms', [AdminReportsController::class, 'maintenanceAlarms']);

  //Maintenance
  Route::get('/maintenance', [AdminMaintenanceController::class, 'index']);
  Route::get('/get/maintenance/parameter/{id}', [AdminMaintenanceController::class, 'getParameters']);
  Route::post('/maintenance/parameters/update', [AdminMaintenanceController::class, 'parameters']);
  Route::post('/create/maintenance', [AdminMaintenanceController::class, 'create']);
  Route::get('/get/maintenance/{id}', [AdminMaintenanceController::class, 'get']);
  Route::post('/update/maintenance', [AdminMaintenanceController::class, 'update']);
  Route::post('/update/maintenance/status', [AdminMaintenanceController::class, 'updateStatus']);
  Route::get('/delete/maintenance/{id}', [AdminMaintenanceController::class, 'delete']);

  // Trends
  // Route::get('/trends/checklists', [AdminTrendsController::class, 'checklists']);
  Route::get('/trends/checklists/observations', [AdminTrendsController::class, 'observations']);
  Route::get('/trends/checklists/observations/evolution', [AdminTrendsController::class, 'evolution']);

  Route::get('historical/trends/checklists', [AdminHistoricalTrendsController::class, 'checklists']);

  // Route::get('/trends/control', [AdminTrendsController::class, 'control']);
  Route::get('/trends/control/accelerations', [AdminTrendsController::class, 'accelerations']);
  Route::get('/trends/control/geofences', [AdminTrendsController::class, 'geofences']);
  Route::get('/trends/control/braking', [AdminTrendsController::class, 'braking']);
  Route::get('/trends/control/impacts', [AdminTrendsController::class, 'impacts']);
  Route::get('/trends/control/ignition', [AdminTrendsController::class, 'ignition']);
  Route::get('/trends/control/working/hours', [AdminTrendsController::class, 'working_hours']);
  Route::get('/trends/control/overspeed/count', [AdminTrendsController::class, 'overspeedCount']);

  Route::get('historical/trends/control', [AdminHistoricalTrendsController::class, 'control']);

  // Route::get('/trends/maintenance', [AdminTrendsController::class, 'maintenance']);
  Route::get('/trends/maintenance/total', [AdminTrendsController::class, 'totalMaintenance']);
  Route::get('/trends/maintenance/next', [AdminTrendsController::class, 'nextMaintenance']);

  Route::get('historical/trends/maintenance', [AdminHistoricalTrendsController::class, 'maintenance']);

  Route::get('/trends/security', [AdminTrendsController::class, 'security']);
  Route::get('/trends/security/operator', [AdminTrendsController::class, 'operator']);

  // Route::get('/trends/productivity', [AdminTrendsController::class, 'productivity']);
  Route::get('/trends/productivity/driving/shift', [AdminTrendsController::class, 'drivingShift']);
  Route::get('/trends/productivity/driving/ignition', [AdminTrendsController::class, 'drivingIgnition']);
  Route::get('/trends/productivity/ignition', [AdminTrendsController::class, 'ignitionProductivity']);
  Route::get('/trends/productivity/idle', [AdminTrendsController::class, 'idleProductivity']);
  Route::get('/trends/productivity/activity', [AdminTrendsController::class, 'activity']);
  Route::get('/trends/productivity/distance', [AdminTrendsController::class, 'distance']);

  Route::get('historical/trends/productivity', [AdminHistoricalTrendsController::class, 'productivity']);

  //Stats
  // Route::get('/stats/checklists', [AdminStatsController::class, 'checklists']);
  // Route::get('/stats/checklists/count/{from}/{to}', [AdminStatsController::class, 'countChecklists']);
  // Route::get('/stats/control', [AdminStatsController::class, 'control']);
  // Route::get('/stats/checklists/distribution/{from}/{to}', [AdminStatsController::class, 'distribution']);
  // Route::get('/stats/checklists/remark/{from}/{to}', [AdminStatsController::class, 'remark']);
  // Route::get('/stats/control/status', [AdminStatsController::class, 'status']);
  // Route::get('/stats/control/ignition', [AdminStatsController::class, 'ignition']);
  // Route::get('/stats/working/hours/{from}/{to}', [AdminStatsController::class, 'working_hours']);
  // Route::get('/stats/operator/idling/{from}/{to}', [AdminStatsController::class, 'idleEvents']);
  // Route::get('/stats/events/locations/{from}/{to}', [AdminStatsController::class, 'eventsLocations']);
  // Route::get('/stats/maintenance', [AdminStatsController::class, 'maintenance']);
  // Route::get('/stats/maintenance/count/{from}/{to}', [AdminStatsController::class, 'maintenanceCount']);
  // Route::get('/stats/maintenance/next/preventive', [AdminStatsController::class, 'nextPreventiveHours']);
  // Route::get('/stats/maintenance/next/general', [AdminStatsController::class, 'nextGeneralHours']);
  // Route::get('/stats/maintenance/odometer', [AdminStatsController::class, 'odometerMaintenance']);
  // Route::get('/stats/maintenance/alarms/{from}/{to}', [AdminStatsController::class, 'alarms']);
  // Route::get('/stats/maintenance/accumulated/hours', [AdminStatsController::class, 'accumulatedHours']);
  // Route::get('/stats/productivity', [AdminStatsController::class, 'productivity']);
  // Route::get('/stats/productivity/utilization/{from}/{to}', [AdminStatsController::class, 'utilization']);
  // Route::get('/stats/productivity/inactivity/{from}/{to}', [AdminStatsController::class, 'inactivity']);
  // Route::get('/stats/productivity/gross/utilization/{from}/{to}', [AdminStatsController::class, 'grossUtilization']);
  // Route::get('/stats/productivity/idle/events/{from}/{to}', [AdminStatsController::class, 'idlingEvents']);
  // Route::get('/stats/security', [AdminStatsController::class, 'security']);
  // Route::get('/stats/security/operator', [AdminStatsController::class, 'operator']);
  // Route::get('/stats/security/geofence/{from}/{to}', [AdminStatsController::class, 'geofence']);
  // Route::get('/stats/security/impacts/{from}/{to}', [AdminStatsController::class, 'impacts']);
  // Route::get('/stats/scoring', [AdminStatsController::class, 'scoring']);
  // Route::get('/stats/scoring/forklift', [AdminStatsController::class, 'forklift_scoring']);
  // Route::get('/stats/scoring/operator/{from}/{to}', [AdminStatsController::class, 'operator_scoring']);
  // Route::get('/stats/documents', [AdminStatsController::class, 'documents']);
  // Route::get('/stats/documents/forklift', [AdminStatsController::class, 'forklift_documents']);
  // Route::get('/stats/documents/operator', [AdminStatsController::class, 'operator_documents']);

  Route::get('historical/stats/checklists', [AdminHistoricalReportController::class, 'checklists']);
  Route::get('historical/stats/control', [AdminHistoricalReportController::class, 'control']);
  Route::get('historical/stats/control/forklift/utilization', [AdminHistoricalReportController::class, 'forkliftUsage']);
  Route::get('historical/stats/control/operator/utilization', [AdminHistoricalReportController::class, 'operatorUsage']);
  Route::get('historical/stats/maintenance', [AdminHistoricalReportController::class, 'maintenance']);
  Route::get('historical/stats/productivity', [AdminHistoricalReportController::class, 'productivity']);
  Route::get('historical/stats/security', [AdminHistoricalReportController::class, 'security']);
  Route::get('historical/stats/scoring', [AdminHistoricalReportController::class, 'scoring']);
  Route::get('historical/stats/documents', [AdminHistoricalReportController::class, 'documents']);
  Route::get('historical/stats/control/status', [AdminHistoricalReportController::class, 'status']);
  Route::get('historical/stats/control/operator', [AdminHistoricalReportController::class, 'getOperatorStats']);
  Route::get('historical/stats/working/hours/{from}/{to}', [AdminHistoricalReportController::class, 'working_hours']);
  Route::get('historical/stats/operator/idling/{from}/{to}', [AdminHistoricalReportController::class, 'idleEvents']);
  Route::get('historical/stats/events/locations/{from}/{to}', [AdminHistoricalReportController::class, 'eventsLocations']);
  Route::get('historical/stats/checklists/count/{from}/{to}', [AdminHistoricalReportController::class, 'countChecklists']);
  Route::get('historical/stats/checklist/inspection/operator/{from}/{to}', [AdminHistoricalReportController::class, 'inspection_operator']);
  Route::get('historical/stats/checklist/inspection/forklift/{from}/{to}', [AdminHistoricalReportController::class, 'forklift_operator']);
  Route::get('historical/maintenance/stats/by-equipment/{from}/{to}', [AdminHistoricalReportController::class, 'getMaintenanceByEquipment']);
  Route::get('historical/maintenance/hours-by-equipment/{from}/{to}', [AdminHistoricalReportController::class, 'getMaintenanceHoursByEquipment']);
  Route::get('historical/stats/security/geofence/{from}/{to}', [AdminHistoricalReportController::class, 'geofence']);
  Route::get('historical/stats/security/impacts/{from}/{to}', [AdminHistoricalReportController::class, 'impacts']);
  Route::get('historical/stats/scoring/forklift', [AdminHistoricalReportController::class, 'forklift_scoring']);
  Route::get('historical/stats/scoring/operator/{from}/{to}', [AdminHistoricalReportController::class, 'operator_scoring']);
  Route::get('historical/stats/productivity/utilization/{from}/{to}', [AdminHistoricalReportController::class, 'utilization']);
  Route::get('historical/stats/productivity/idle/events/{from}/{to}', [AdminHistoricalReportController::class, 'idlingEvents']);
  Route::get('historical/stats/productivity/gross/utilization/{from}/{to}', [AdminHistoricalReportController::class, 'grossUtilization']);
  Route::get('historical/equipment-hours/{from}/{to}', [AdminHistoricalReportController::class, 'equipmentHours']);

  Route::get('/events/list', [AdminHistoricalReportController::class, 'eventsList']);

  Route::get('/stats/checklists', [AdminRealTimeReportController::class, 'checklists']);
  Route::get('/stats/checklists/distribution/{from}/{to}', [AdminRealTimeReportController::class, 'distribution']);
  Route::get('/stats/checklists/remark/{from}/{to}', [AdminRealTimeReportController::class, 'remark']);

  Route::get('/stats/control', [AdminRealTimeReportController::class, 'control']);
  Route::get('/stats/control/ignition', [AdminRealTimeReportController::class, 'ignition']);

  Route::get('/stats/maintenance', [AdminRealTimeReportController::class, 'maintenance']);
  Route::get('/stats/maintenance/count/{from}/{to}', [AdminRealTimeReportController::class, 'maintenanceCount']);
  Route::get('/stats/maintenance/next/preventive', [AdminRealTimeReportController::class, 'nextPreventiveHours']);
  Route::get('/stats/maintenance/next/general', [AdminRealTimeReportController::class, 'nextGeneralHours']);
  Route::get('/stats/maintenance/odometer', [AdminRealTimeReportController::class, 'odometerMaintenance']);
  Route::get('/stats/maintenance/alarms/{from}/{to}', [AdminRealTimeReportController::class, 'alarms']);
  Route::get('/stats/maintenance/accumulated/hours', [AdminRealTimeReportController::class, 'accumulatedHours']);
  Route::get('/stats/checklists/count/{from}/{to}', [AdminRealTimeReportController::class, 'countChecklists']);
  Route::get('/stats/control/status', [AdminRealTimeReportController::class, 'status']);
  Route::get('/stats/working/hours/{from}/{to}', [AdminRealTimeReportController::class, 'working_hours']);
  Route::get('/stats/operator/idling/{from}/{to}', [AdminRealTimeReportController::class, 'idleEvents']);
  Route::get('/stats/events/locations/{from}/{to}', [AdminRealTimeReportController::class, 'eventsLocations']);


  Route::get('/stats/productivity', [AdminRealTimeReportController::class, 'productivity']);
  Route::get('/stats/productivity/utilization/{from}/{to}', [AdminRealTimeReportController::class, 'utilization']);
  Route::get('/stats/productivity/inactivity/{from}/{to}', [AdminRealTimeReportController::class, 'inactivity']);
  Route::get('/stats/productivity/gross/utilization/{from}/{to}', [AdminRealTimeReportController::class, 'grossUtilization']);
  Route::get('/stats/productivity/idle/events/{from}/{to}', [AdminRealTimeReportController::class, 'idlingEvents']);
  Route::get('/stats/security/geofence/{from}/{to}', [AdminRealTimeReportController::class, 'geofence']);
  Route::get('/stats/security/impacts/{from}/{to}', [AdminRealTimeReportController::class, 'impacts']);

  Route::get('/stats/security', [AdminRealTimeReportController::class, 'security']);
  Route::get('/stats/security/operator', [AdminRealTimeReportController::class, 'operator']);


  Route::get('/stats/scoring', [AdminRealTimeReportController::class, 'scoring']);
  Route::get('/stats/scoring/forklift', [AdminRealTimeReportController::class, 'forklift_scoring']);
  Route::get('/stats/scoring/operator/{from}/{to}', [AdminRealTimeReportController::class, 'operator_scoring']);

  Route::get('/stats/documents', [AdminRealTimeReportController::class, 'documents']);
  Route::get('/stats/documents/forklift', [AdminRealTimeReportController::class, 'forklift_documents']);
  Route::get('/stats/documents/operator', [AdminRealTimeReportController::class, 'operator_documents']);


  //Weights
  Route::get('weights', [AdminWeightController::class, 'index']);
  Route::post('update/weight', [AdminWeightController::class, 'update']);

  //Parameters
  Route::get('parameters', [AdminParameterController::class, 'index']);
  Route::post('update/parameter', [AdminParameterController::class, 'update']);

  //Limits
  Route::get('limits', [AdminLimitsController::class, 'index']);
  Route::post('update/limit', [AdminLimitsController::class, 'update']);


  //Shifts
  Route::get('/shifts', [AdminShiftsController::class, 'index']);
  Route::post('create/shift', [AdminShiftsController::class, 'create']);
  Route::get('/get/shift/{id}', [AdminShiftsController::class, 'get']);
  Route::post('/update/shift', [AdminShiftsController::class, 'update']);
  Route::get('/delete/shift/{id}', [AdminShiftsController::class, 'delete']);



  // Real Time & historical (maintenance)
  Route::get('/real/time/maintenance/performed', [AdminRealTimeMaintenanceController::class, 'maintenancePerformed']);
  Route::post('/real/time/maintenance/performed/update', [AdminRealTimeMaintenanceController::class, 'update']);
  Route::get('/real/time/maintenance/performed/get/maintenance/{id}', [AdminRealTimeMaintenanceController::class, 'get']);
  Route::get('/real/time/maintenance/performed/delete/{id}', [AdminRealTimeMaintenanceController::class, 'delete']);
  Route::post('/real/time/maintenance/performed/update/status', [AdminRealTimeMaintenanceController::class, 'updateStatus']);
  Route::post('/real/time/maintenance/performed/create', [AdminRealTimeMaintenanceController::class, 'create']);
  Route::get('/historical/maintenance/performed', [AdminRealTimeMaintenanceController::class, 'historicalMaintenancePerformed']);
  Route::get('/print/QR/code', [AdminRealTimeMaintenanceController::class, 'print_qr']);
});

Route::group(['middleware' => ['userauth']], function () {
  Route::get('/dashboard', [UserDashboardController::class, 'index']);
  Route::get('/dashboard/fleet/utilization', [UserDashboardController::class, 'fleetUtilization']);
  Route::get('/dashboard/fleet/inactivity/shift', [UserDashboardController::class, 'inactivityShift']);
  Route::get('change/lang', [UserDashboardController::class, 'lang_change'])->name('User.LangChange');
  Route::get('get/checklists/count', [UserDashboardController::class, 'checklists']);
  Route::get('get/maintenances/count', [UserDashboardController::class, 'maintenance']);
  Route::get('get/operators/count', [UserDashboardController::class, 'operator']);
  Route::get('devices/working/hours', [UserDashboardController::class, 'working_hours']);
  Route::get('devices/alarms', [UserDashboardController::class, 'alarms']);
  Route::get('devices/distance', [UserDashboardController::class, 'distance']);
  Route::get('devices/status', [UserDashboardController::class, 'status']);
  Route::get('devices/shifts', [UserDashboardController::class, 'shifts']);

  Route::get('users', [UserController::class, 'index']);
  Route::post('/create/user', [UserController::class, 'create']);
  Route::get('/get/user/{id}', [UserController::class, 'get']);
  Route::post('/update/user', [UserController::class, 'update']);
  Route::get('/user/delete/{id}', [UserController::class, 'delete']);
  Route::post('/change/password', [UserController::class, 'change_password']);
  Route::put('user-status/{id}', [UserController::class, 'changeStatus']);

  Route::get('operators', [UserController::class, 'operators']);
  Route::post('/create/operator', [UserController::class, 'createOperator']);
  Route::post('/update/operator', [UserController::class, 'updateOperator']);
  Route::get('/get/company/shifts', [UserShiftsController::class, 'companyShifts']);
  Route::post('/change/user/shift', [UserController::class, 'changeShift']);

  Route::get('/maintenance/technician', [UserController::class, 'maintenanceTechnician']);
  Route::post('/create/technicians', [UserController::class, 'createTechnician']);

  Route::get('/warehouses', [UserWarehouseController::class, 'index']);
  Route::post('/create/warehouse', [UserWarehouseController::class, 'create']);
  Route::get('/get/warehouse/{id}', [UserWarehouseController::class, 'get']);
  Route::post('/update/warehouse', [UserWarehouseController::class, 'update']);
  Route::get('/warehouse/delete/{id}', [UserWarehouseController::class, 'delete']);
  Route::get('/get/company/warehouses/{id}', [UserWarehouseController::class, 'compayWarehouses']);

  Route::get('/forklifts', [UserForkliftsController::class, 'index']);
  Route::post('/create/forklift', [UserForkliftsController::class, 'create']);
  Route::get('/get/forklift/{id}', [UserForkliftsController::class, 'get']);
  Route::post('/update/forklift/status', [UserForkliftsController::class, 'changeAvailability']);
  Route::post('/update/forklift', [UserForkliftsController::class, 'update']);
  Route::get('/update/forklift/restriction/{forklift}/{status}', [UserForkliftsController::class, 'updateRestriction']);
  Route::get('/forklift/delete/{id}', [UserForkliftsController::class, 'delete']);
  Route::put('/forklift-status/{id}', [UserForkliftsController::class, 'changeStatus']);
  Route::get('/forklifts/positions', [UserForkliftsController::class, 'positions']);
  Route::get('/device/position/{id}', [UserForkliftsController::class, 'getPosiiton']);
  Route::get('/forklift/maintenances/{id}', [UserForkliftsController::class, 'allMaintenance']);

  //Inspections
  Route::get('/inspections', [UserInspectionController::class, 'index']);
  Route::get('/inspection/details/{id}', [UserInspectionController::class, 'details']);
  Route::get('/inspections/fuel', [UserInspectionController::class, 'fuel']);
  Route::get('inspections/electric', [UserInspectionController::class, 'electric']);
  Route::get('custom/inspections', [UserInspectionController::class, 'customInspections']);
  Route::post('/create/custom/inspection/questions', [UserInspectionController::class, 'storeCustomQuestions']);
  Route::get('custom/inspection/details/{id}', [UserInspectionController::class, 'customInspectionDetails']);
  Route::get('/checklist/disable/{forklift}', [UserInspectionController::class, 'disableChecklist']);
  Route::post('/update/inspection/questions', [UserInspectionController::class, 'inspectionQuestions']);

  //Inspection Groups
  Route::get('/inspections/groups', [UserInspectionController::class, 'groups']);
  Route::post('/save/inspection/group', [UserInspectionController::class, 'groupCreate']);
  Route::post('/update/inspection/group', [UserInspectionController::class, 'groupUpdate']);
  Route::get('/edit/inspection/group/{id}', [UserInspectionController::class, 'editGroup']);
  Route::get('/delete/inspection/group/{id}', [UserInspectionController::class, 'deleteGroup']);
  Route::get('/get/inspection/question/{type}/{group}/{subgroup}', [UserInspectionController::class, 'groupQuestions']);

  // post query 
  Route::get('/post/query', [UserPostQueryController::class, 'postQuery']);
  Route::post('/update/post/query/check', [UserPostQueryController::class, 'checkPostQuery']);
  Route::post('/save/operator/emails', [UserPostQueryController::class, 'saveEmails']);
  //Reports

  // Route::get('operational/control', [UserReportsController::class, 'control']);
  // Route::get('operational/maintenance', [UserReportsController::class, 'maintenance']);
  // Route::get('operational/productivity', [UserReportsController::class, 'productivity']);
  // Route::get('operational/security', [UserReportsController::class, 'security']);
  // Route::get('documents/forklifts', [UserReportsController::class, 'forklift']);
  // Route::get('documents/operator', [UserReportsController::class, 'operator']);
  // Route::get('scoring/forklifts', [UserReportsController::class, 'forklift_scoring']);
  // Route::get('scoring/operator', [UserReportsController::class, 'operator_scoring']);

  Route::get('operational/control', [UserRealTimeDashboardController::class, 'operationalControl']);
  Route::get('operational/maintenance', [UserRealTimeDashboardController::class, 'operationalMaintenance']);
  Route::get('operational/productivity', [UserRealTimeDashboardController::class, 'operationalProductivity']);
  Route::get('operational/security', [UserRealTimeDashboardController::class, 'operationalSecurity']);
  Route::get('documents/forklifts', [UserRealTimeDashboardController::class, 'documentForklift']);
  Route::get('documents/operator', [UserRealTimeDashboardController::class, 'documentOperator']);
  Route::get('documents/warehouse', [UserRealTimeDashboardController::class, 'documentWarehouse']);
  Route::get('performance/forklifts', [UserRealTimeDashboardController::class, 'performanceForklift']);
  Route::get('performance/operator', [UserRealTimeDashboardController::class, 'performanceOperator']);
  Route::get('performance/warehouse', [UserRealTimeDashboardController::class, 'performanceWarehouse']);
  Route::get('scoring/forklifts', [UserRealTimeDashboardController::class, 'scoringForklift']);
  Route::get('scoring/operator', [UserRealTimeDashboardController::class, 'scoweightringOperator']);
  Route::get('scoring/warehouse', [UserRealTimeDashboardController::class, 'scoringWarehouse']);

  //  historical dashboard
  Route::get('historical/performance/forklifts', [UserHistoricalDashboardController::class, 'performanceForklift']);
  Route::get('historical/performance/operator', [UserHistoricalDashboardController::class, 'performanceOperator']);
  Route::get('historical/performance/warehouse', [UserHistoricalDashboardController::class, 'performanceWarehouse']);

  Route::get('historical/productivity/forklifts', [UserHistoricalDashboardController::class, 'productivityForklift']);
  Route::get('historical/productivity/operator', [UserHistoricalDashboardController::class, 'productivityOperator']);
  Route::get('historical/productivity/warehouse', [UserHistoricalDashboardController::class, 'productivityWarehouse']);

  Route::get('historical/maintenance/forklifts', [UserHistoricalDashboardController::class, 'maintenanceForklift']);
  Route::get('historical/maintenance/warehouse', [UserHistoricalDashboardController::class, 'maintenanceWarehouse']);

  Route::get('historical/scoring/forklifts', [UserHistoricalDashboardController::class, 'scoringForklift']);
  Route::get('historical/scoring/operator', [UserHistoricalDashboardController::class, 'scoringOperator']);
  Route::get('historical/scoring/warehouse', [UserHistoricalDashboardController::class, 'scoringWarehouse']);

  Route::get('/historical/inspections/fuel', [UserHistoricalDashboardController::class, 'fuel']);
  Route::get('/historical/inspections/electric', [UserHistoricalDashboardController::class, 'electric']);

  Route::post('get/maintenance/count', [UserReportsController::class, 'maintenanceCount']);
  Route::get('immobilize/forklift/{id}/{type}', [UserReportsController::class, 'immobilize']);
  Route::post('operational/productivity/utilization', [UserReportsController::class, 'productivityUtilization']);
  Route::post('/get/operator/checklists', [UserReportsController::class, 'getChecklists']);
  Route::get('scoring/scoring', [UserReportsController::class, 'scoring_scoring']);

  Route::get('get/device/path', [UserReportsController::class, 'getDevicePath']);
  Route::get('get/device/path/ignition', [UserReportsController::class, 'getDevicePathIgnition']);

  Route::post('get/alarms', [UserReportsController::class, 'getAlarms']);
  Route::post('get/maintenance/alarms', [UserReportsController::class, 'maintenanceAlarms']);

  //Weights
  Route::get('weights', [UserWeightController::class, 'index']);
  Route::post('update/weight', [UserWeightController::class, 'update']);

  //Parameters
  Route::get('parameters', [UserParameterController::class, 'index']);
  Route::post('update/parameter', [UserParameterController::class, 'update']);

  //Limits
  Route::get('limits', [UserLimitsController::class, 'index']);
  Route::post('update/limit', [UserLimitsController::class, 'update']);

  //Maintenance
  Route::get('/maintenance', [UserMaintenanceController::class, 'index']);
  Route::get('/get/maintenance/parameters/{id}', [UserMaintenanceController::class, 'getParameter']);
  Route::post('/maintenance/parameters/update', [UserMaintenanceController::class, 'parameters']);
  Route::post('/create/maintenance', [UserMaintenanceController::class, 'create']);
  Route::get('/get/maintenance/{id}', [UserMaintenanceController::class, 'get']);
  Route::post('/update/maintenance', [UserMaintenanceController::class, 'update']);
  Route::post('/update/maintenance/status', [UserMaintenanceController::class, 'updateStatus']);
  Route::get('/delete/maintenance/{id}', [UserMaintenanceController::class, 'delete']);

  // Trends
  // Route::get('/trends/checklists', [UserTrendsController::class, 'checklists']);
  Route::get('/trends/checklists/observations', [UserTrendsController::class, 'observations']);
  Route::get('/trends/checklists/observations/evolution', [UserTrendsController::class, 'evolution']);

  Route::get('historical/trends/checklists', [UserHistoricalTrendsController::class, 'checklists']);

  // Route::get('/trends/control', [UserTrendsController::class, 'control']);
  Route::get('/trends/control/accelerations', [UserTrendsController::class, 'accelerations']);
  Route::get('/trends/control/geofences', [UserTrendsController::class, 'geofences']);
  Route::get('/trends/control/braking', [UserTrendsController::class, 'braking']);
  Route::get('/trends/control/impacts', [UserTrendsController::class, 'impacts']);
  Route::get('/trends/control/working/hours', [UserTrendsController::class, 'working_hours']);
  Route::get('/trends/control/ignition', [UserTrendsController::class, 'ignition']);
  Route::get('/trends/control/overspeed/count', [UserTrendsController::class, 'overspeedCount']);

  Route::get('historical/trends/control', [UserHistoricalTrendsController::class, 'control']);


  // Route::get('/trends/maintenance', [UserTrendsController::class, 'maintenance']);
  Route::get('/trends/maintenance/total', [UserTrendsController::class, 'totalMaintenance']);
  Route::get('/trends/maintenance/next', [UserTrendsController::class, 'nextMaintenance']);

  Route::get('historical/trends/maintenance', [UserHistoricalTrendsController::class, 'maintenance']);

  Route::get('/trends/security', [UserTrendsController::class, 'security']);
  Route::get('/trends/security/operator', [UserTrendsController::class, 'operator']);

  // Route::get('/trends/productivity', [UserTrendsController::class, 'productivity']);
  Route::get('/trends/productivity/driving/shift', [UserTrendsController::class, 'drivingShift']);
  Route::get('/trends/productivity/driving/ignition', [UserTrendsController::class, 'drivingIgnition']);
  Route::get('/trends/productivity/ignition', [UserTrendsController::class, 'ignitionProductivity']);
  Route::get('/trends/productivity/idle', [UserTrendsController::class, 'idleProductivity']);
  Route::get('/trends/productivity/activity', [UserTrendsController::class, 'activity']);

  Route::get('historical/trends/productivity', [UserHistoricalTrendsController::class, 'productivity']);

  //Stats
  // Route::get('/stats/checklists', [UserStatsController::class, 'checklists']);
  // Route::get('/stats/checklists/count/{from}/{to}', [UserStatsController::class, 'countChecklists']);
  // Route::get('/stats/checklists/distribution/{from}/{to}', [UserStatsController::class, 'distribution']);
  // Route::get('/stats/checklists/remark/{from}/{to}', [UserStatsController::class, 'remark']);
  // Route::get('/stats/control', [UserStatsController::class, 'control']);
  // Route::get('/stats/events/locations/{from}/{to}', [UserStatsController::class, 'eventsLocations']);
  // Route::get('/stats/operator/idling/{from}/{to}', [UserStatsController::class, 'idleEvents']);
  // Route::get('/stats/working/hours/{from}/{to}', [UserStatsController::class, 'working_hours']);
  // Route::get('/stats/control/status', [UserStatsController::class, 'status']);
  // Route::get('/stats/control/ignition', [UserStatsController::class, 'ignition']);
  // Route::get('/stats/maintenance', [UserStatsController::class, 'maintenance']);
  // Route::get('/stats/maintenance/count/{from}/{to}', [UserStatsController::class, 'maintenanceCount']);
  // Route::get('/stats/maintenance/next/preventive', [UserStatsController::class, 'nextPreventiveHours']);
  // Route::get('/stats/maintenance/next/general', [UserStatsController::class, 'nextGeneralHours']);
  // Route::get('/stats/maintenance/odometer', [UserStatsController::class, 'odometerMaintenance']);
  // Route::get('/stats/maintenance/alarms/{from}/{to}', [UserStatsController::class, 'alarms']);
  // Route::get('/stats/maintenance/accumulated/hours', [UserStatsController::class, 'accumulatedHours']);
  // Route::get('/stats/productivity', [UserStatsController::class, 'productivity']);
  // Route::get('/stats/productivity/utilization/{from}/{to}', [UserStatsController::class, 'utilization']);
  // Route::get('/stats/productivity/inactivity/{from}/{to}', [UserStatsController::class, 'inactivity']);
  // Route::get('/stats/productivity/gross/utilization/{from}/{to}', [UserStatsController::class, 'grossUtilization']);
  // Route::get('/stats/productivity/idle/events/{from}/{to}', [UserStatsController::class, 'idlingEvents']);
  // Route::get('/stats/security', [UserStatsController::class, 'security']);
  // Route::get('/stats/security/operator', [UserStatsController::class, 'operator']);
  // Route::get('/stats/security/geofence/{from}/{to}', [UserStatsController::class, 'geofence']);
  // Route::get('/stats/security/impacts/{from}/{to}', [UserStatsController::class, 'impacts']);
  // Route::get('/stats/scoring', [UserStatsController::class, 'scoring']);
  // Route::get('/stats/scoring/forklift', [UserStatsController::class, 'forklift_scoring']);
  // Route::get('/stats/scoring/operator/{from}/{to}', [UserStatsController::class, 'operator_scoring']);
  // Route::get('/stats/documents', [UserStatsController::class, 'documents']);
  // Route::get('/stats/documents/forklift', [UserStatsController::class, 'forklift_documents']);
  // Route::get('/stats/documents/operator', [UserStatsController::class, 'operator_documents']);


  Route::get('historical/stats/checklists', [UserHistoricalReportController::class, 'checklists']);
  Route::get('historical/stats/control', [UserHistoricalReportController::class, 'control']);
  Route::get('historical/stats/control/forklift/utilization', [UserHistoricalReportController::class, 'forkliftUsage']);
  Route::get('historical/stats/control/operator/utilization', [UserHistoricalReportController::class, 'operatorUsage']);
  Route::get('historical/stats/maintenance', [UserHistoricalReportController::class, 'maintenance']);
  Route::get('historical/stats/productivity', [UserHistoricalReportController::class, 'productivity']);
  Route::get('historical/stats/security', [UserHistoricalReportController::class, 'security']);
  Route::get('historical/stats/scoring', [UserHistoricalReportController::class, 'scoring']);
  Route::get('historical/stats/documents', [UserHistoricalReportController::class, 'documents']);
  Route::get('historical/stats/control/status', [UserHistoricalReportController::class, 'status']);
  Route::get('historical/stats/control/operator', [UserHistoricalReportController::class, 'getOperatorStats']);
  Route::get('historical/stats/working/hours/{from}/{to}', [UserHistoricalReportController::class, 'working_hours']);
  Route::get('historical/stats/operator/idling/{from}/{to}', [UserHistoricalReportController::class, 'idleEvents']);
  Route::get('historical/stats/events/locations/{from}/{to}', [UserHistoricalReportController::class, 'eventsLocations']);
  Route::get('historical/stats/checklists/count/{from}/{to}', [UserHistoricalReportController::class, 'countChecklists']);
  Route::get('historical/stats/checklist/inspection/operator/{from}/{to}', [UserHistoricalReportController::class, 'inspection_operator']);
  Route::get('historical/stats/checklist/inspection/forklift/{from}/{to}', [UserHistoricalReportController::class, 'forklift_operator']);
  Route::get('historical/maintenance/stats/by-equipment/{from}/{to}', [UserHistoricalReportController::class, 'getMaintenanceByEquipment']);
  Route::get('historical/maintenance/hours-by-equipment/{from}/{to}', [UserHistoricalReportController::class, 'getMaintenanceHoursByEquipment']);
  Route::get('historical/stats/security/geofence/{from}/{to}', [UserHistoricalReportController::class, 'geofence']);
  Route::get('historical/stats/security/impacts/{from}/{to}', [UserHistoricalReportController::class, 'impacts']);
  Route::get('historical/stats/scoring/forklift', [UserHistoricalReportController::class, 'forklift_scoring']);
  Route::get('historical/stats/scoring/operator/{from}/{to}', [UserHistoricalReportController::class, 'operator_scoring']);

  Route::get('historical/stats/productivity/utilization/{from}/{to}', [UserHistoricalReportController::class, 'utilization']);
  Route::get('historical/stats/productivity/idle/events/{from}/{to}', [UserHistoricalReportController::class, 'idlingEvents']);
  Route::get('historical/stats/productivity/gross/utilization/{from}/{to}', [UserHistoricalReportController::class, 'grossUtilization']);
  Route::get('historical/equipment-hours/{from}/{to}', [UserHistoricalReportController::class, 'equipmentHours']);

  Route::get('/events/list', [UserHistoricalReportController::class, 'eventsList']);

  Route::get('/stats/checklists', [UserRealTimeReportController::class, 'checklists']);
  Route::get('/stats/checklists/distribution/{from}/{to}', [UserRealTimeReportController::class, 'distribution']);
  Route::get('/stats/checklists/remark/{from}/{to}', [UserRealTimeReportController::class, 'remark']);

  Route::get('/stats/control', [UserRealTimeReportController::class, 'control']);
  Route::get('/stats/control/status', [UserRealTimeReportController::class, 'status']);
  Route::get('/stats/control/ignition', [UserRealTimeReportController::class, 'ignition']);
  Route::get('/stats/working/hours/{from}/{to}', [UserRealTimeReportController::class, 'working_hours']);
  Route::get('/stats/operator/idling/{from}/{to}', [UserRealTimeReportController::class, 'idleEvents']);
  Route::get('/stats/events/locations/{from}/{to}', [UserRealTimeReportController::class, 'eventsLocations']);

  Route::get('/stats/maintenance', [UserRealTimeReportController::class, 'maintenance']);
  Route::get('/stats/maintenance/count/{from}/{to}', [UserRealTimeReportController::class, 'maintenanceCount']);
  Route::get('/stats/maintenance/next/preventive', [UserRealTimeReportController::class, 'nextPreventiveHours']);
  Route::get('/stats/maintenance/next/general', [UserRealTimeReportController::class, 'nextGeneralHours']);
  Route::get('/stats/maintenance/odometer', [UserRealTimeReportController::class, 'odometerMaintenance']);
  Route::get('/stats/maintenance/alarms/{from}/{to}', [UserRealTimeReportController::class, 'alarms']);
  Route::get('/stats/maintenance/accumulated/hours', [UserRealTimeReportController::class, 'accumulatedHours']);
  Route::get('/stats/checklists/count/{from}/{to}', [UserRealTimeReportController::class, 'countChecklists']);
  Route::get('/stats/security/geofence/{from}/{to}', [UserRealTimeReportController::class, 'geofence']);
  Route::get('/stats/security/impacts/{from}/{to}', [UserRealTimeReportController::class, 'impacts']);

  Route::get('/stats/security', [UserRealTimeReportController::class, 'security']);
  Route::get('/stats/security/operator', [UserRealTimeReportController::class, 'operator']);

  Route::get('/stats/productivity', [UserRealTimeReportController::class, 'productivity']);
  Route::get('/stats/productivity/utilization/{from}/{to}', [UserRealTimeReportController::class, 'utilization']);
  Route::get('/stats/productivity/inactivity/{from}/{to}', [UserRealTimeReportController::class, 'inactivity']);
  Route::get('/stats/productivity/gross/utilization/{from}/{to}', [UserRealTimeReportController::class, 'grossUtilization']);
  Route::get('/stats/productivity/idle/events/{from}/{to}', [UserRealTimeReportController::class, 'idlingEvents']);

  Route::get('/stats/scoring', [UserRealTimeReportController::class, 'scoring']);
  Route::get('/stats/scoring/forklift', [UserRealTimeReportController::class, 'forklift_scoring']);
  Route::get('/stats/scoring/operator/{from}/{to}', [UserRealTimeReportController::class, 'operator_scoring']);

  Route::get('/stats/documents', [UserRealTimeReportController::class, 'documents']);
  Route::get('/stats/documents/forklift', [UserRealTimeReportController::class, 'forklift_documents']);
  Route::get('/stats/documents/operator', [UserRealTimeReportController::class, 'operator_documents']);


  //Shifts
  Route::get('/shifts', [UserShiftsController::class, 'index']);
  Route::post('create/shift', [UserShiftsController::class, 'create']);
  Route::get('/get/shift/{id}', [UserShiftsController::class, 'get']);
  Route::post('/update/shift', [UserShiftsController::class, 'update']);
  Route::get('/delete/shift/{id}', [UserShiftsController::class, 'delete']);


  // Real Time & historical (maintenance)
  Route::get('/real/time/maintenance/performed', [UserRealTimeMaintenanceController::class, 'maintenancePerformed']);
  Route::post('/real/time/maintenance/performed/create', [UserRealTimeMaintenanceController::class, 'create']);
  Route::post('/real/time/maintenance/performed/update', [UserRealTimeMaintenanceController::class, 'update']);
  Route::get('/real/time/maintenance/performed/get/maintenance/{id}', [UserRealTimeMaintenanceController::class, 'get']);
  Route::get('/real/time/maintenance/performed/delete/{id}', [UserRealTimeMaintenanceController::class, 'delete']);
  Route::post('/real/time/maintenance/performed/update/status', [UserRealTimeMaintenanceController::class, 'updateStatus']);
  Route::get('/historical/maintenance/performed', [UserRealTimeMaintenanceController::class, 'historicalMaintenancePerformed']);
  Route::get('/print/QR/code', [UserRealTimeMaintenanceController::class, 'print_qr']);
});
