<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    UserController, AdminController, StudentController, EventController,
    AttendanceController, ServiceRequestController, TaskController,
    GradeController, PerformanceReviewController, NotificationController
};


Route::apiResource('users', UserController::class);
Route::apiResource('admins', AdminController::class);
Route::apiResource('students', StudentController::class);
Route::apiResource('events', EventController::class);
Route::apiResource('attendances', AttendanceController::class); 
Route::apiResource('service-requests', ServiceRequestController::class);
Route::apiResource('tasks', TaskController::class);
Route::apiResource('grades', GradeController::class);
Route::apiResource('performance-reviews', PerformanceReviewController::class);
Route::apiResource('notifications', NotificationController::class);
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
