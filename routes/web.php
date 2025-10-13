<?php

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
| Web Routes (Blade Views)
|--------------------------------------------------------------------------
| These routes render Blade templates instead of JSON APIs.
| Each controller returns a view() instead of response()->json().
*/

Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

// Regions
Route::resource('regions', RegionController::class);

// Districts
Route::resource('districts', DistrictController::class);

// Polling Stations
Route::resource('polling-stations', PollingStationController::class);

// Supporters
Route::resource('supporters', SupporterController::class);
Route::resource('supporter-phones', SupporterPhoneController::class);
Route::resource('supporter-emergency-contacts', SupporterEmergencyContactController::class);

// Operators
Route::resource('operators', OperatorController::class);
Route::resource('operator-phones', OperatorPhoneController::class);
Route::resource('operator-tasks', OperatorTaskController::class);
Route::resource('operator-supporters', OperatorSupporterController::class);
Route::resource('operator-events', OperatorEventController::class);
Route::resource('operator-funds', OperatorFundController::class);
Route::resource('operator-activity-logs', OperatorActivityLogController::class);

// Admins & Actions
Route::resource('actions', ActionController::class);
Route::resource('admins', AdminController::class);
Route::resource('admin-activity-logs', AdminActivityLogController::class);

// Transport
Route::resource('buses', BusController::class);
Route::resource('bus-drivers', BusDriverController::class);
Route::resource('bus-routes', BusRouteController::class);
Route::resource('bus-schedules', BusScheduleController::class);

// Events & Finances
Route::resource('events', EventController::class);
Route::resource('funds', FundController::class);
Route::resource('expenses', ExpenseController::class);
Route::resource('budget-allocations', BudgetAllocationController::class);
Route::resource('expense-categories', ExpenseCategoryController::class);
Route::resource('approval-workflows', ApprovalWorkflowController::class);

// Messages
Route::resource('messages', MessageController::class);
Route::resource('message-recipients', MessageRecipientController::class)->only(['index', 'update']);
Route::resource('message-templates', MessageTemplateController::class);

// Extra Custom Web Routes
Route::get('/financial-summary', [FundController::class, 'summary'])->name('funds.summary');
Route::put('/expenses/{id}/approve', [ExpenseController::class, 'approve'])->name('expenses.approve');
