<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\PollingStationController;
use App\Http\Controllers\SupporterController;
use App\Http\Controllers\SupporterPhoneController;
use App\Http\Controllers\SupporterEmergencyContactController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\OperatorPhoneController;
use App\Http\Controllers\OperatorTaskController;
use App\Http\Controllers\OperatorSupporterController;
use App\Http\Controllers\OperatorEventController;
use App\Http\Controllers\OperatorFundController;
use App\Http\Controllers\OperatorActivityLogController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminActivityLogController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\BusDriverController;
use App\Http\Controllers\BusRouteController;
use App\Http\Controllers\BusScheduleController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FundController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetAllocationController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ApprovalWorkflowController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MessageRecipientController;
use App\Http\Controllers\MessageTemplateController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::apiResource('regions', RegionController::class);
Route::apiResource('districts', DistrictController::class);
Route::apiResource('polling-stations', PollingStationController::class);
Route::apiResource('supporters', SupporterController::class);
Route::apiResource('supporter-phones', SupporterPhoneController::class);
Route::apiResource('supporter-emergency-contacts', SupporterEmergencyContactController::class);
Route::apiResource('operators', OperatorController::class);
Route::apiResource('operator-phones', OperatorPhoneController::class);
Route::apiResource('operator-tasks', OperatorTaskController::class);
Route::apiResource('operator-supporters', OperatorSupporterController::class);
Route::apiResource('operator-events', OperatorEventController::class);
Route::apiResource('operator-funds', OperatorFundController::class);
Route::apiResource('operator-activity-logs', OperatorActivityLogController::class);
Route::apiResource('actions', ActionController::class);
Route::apiResource('admins', AdminController::class);
Route::apiResource('admin-activity-logs', AdminActivityLogController::class);
Route::apiResource('buses', BusController::class);
Route::apiResource('bus-drivers', BusDriverController::class);
Route::apiResource('bus-routes', BusRouteController::class);
Route::apiResource('bus-schedules', BusScheduleController::class);
Route::apiResource('events', EventController::class);
Route::apiResource('funds', FundController::class);
Route::apiResource('expenses', ExpenseController::class);
Route::apiResource('budget-allocations', BudgetAllocationController::class);
Route::apiResource('expense-categories', ExpenseCategoryController::class);
Route::apiResource('approval-workflows', ApprovalWorkflowController::class);

// Extra custom endpoints
Route::put('/expenses/{id}/approve', [ExpenseController::class, 'approve']);
Route::get('/financial-summary', [FundController::class, 'summary']);
Route::apiResource('messages', MessageController::class);
Route::apiResource('message-recipients', MessageRecipientController::class)->only(['index','update']);
Route::apiResource('message-templates', MessageTemplateController::class);