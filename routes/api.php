<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    UserController, AdminController, StudentController, EventController,
    AttendanceController, ServiceRequestController, TaskController,
    GradeController, PerformanceReviewController, NotificationController, AuthController
};

// ==========================
// PUBLIC ROUTES
// ==========================
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


// ==========================
// AUTHENTICATED ROUTES
// ==========================
Route::middleware('auth:sanctum')->group(function () {

    // Auth Self
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);


    // ======================
    // ADMIN-ONLY ROUTES
    // ======================
    Route::middleware('role:admin')->group(function () {

        Route::apiResource('users', UserController::class);
        Route::apiResource('admins', AdminController::class);
        Route::apiResource('students', StudentController::class);
        Route::apiResource('events', EventController::class);
        Route::apiResource('tasks', TaskController::class);
        Route::apiResource('grades', GradeController::class);
        Route::apiResource('performance-reviews', PerformanceReviewController::class);

        // Admin can view ALL attendance
        Route::apiResource('attendances', AttendanceController::class);

        // Admin processes service requests
        Route::apiResource('service-requests', ServiceRequestController::class);
    });


    // ======================
    // STUDENT-ONLY ROUTES
    // ======================
    Route::middleware('role:student')->group(function () {

        // Student-specific views
        Route::get('my/attendance', [AttendanceController::class, 'index']);
        Route::get('my/grades', fn(Request $req) =>
            \App\Models\Grade::where('student_id', $req->user()->student->student_id)->get()
        );

        // Students can create their own service requests
        Route::post('service-requests', [ServiceRequestController::class, 'store']);

        // Students can read their notifications
        Route::get('notifications', [NotificationController::class, 'index']);
    });
});


// default Laravel route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
