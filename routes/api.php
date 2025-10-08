<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Student;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AttendanceController;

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

// Authentication routes for Flutter app
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::get('/verify', [AuthController::class, 'verifyToken']);
    });
});

// Protected routes for Flutter app
Route::middleware(['auth:sanctum', 'role:admin|leader'])->group(function () {
    // Dashboard statistics
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    
    // Attendance routes
    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index']);
        Route::post('/', [AttendanceController::class, 'store']);
        Route::get('/date/{date}', [AttendanceController::class, 'getByDate']);
    });
    
    // Students route for attendance recording
    Route::get('/students', [AttendanceController::class, 'getStudents']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Students API endpoint for attendance creation
Route::middleware(['auth', 'role:admin|leader'])->get('/students', function (Request $request) {
    $query = Student::query();
    
    // Filter by department if provided
    if ($request->has('department') && $request->department) {
        $query->where('department', $request->department);
    }
    
    $students = $query->orderBy('name')->get();
    
    return response()->json($students);
});

// Chatbot API routes - accessible to all authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/chatbot/status', [ChatBotController::class, 'getStatus']);
    Route::get('/chatbot/history', [ChatBotController::class, 'getHistory']);
    Route::post('/chatbot/send', [ChatBotController::class, 'sendMessage']);
    Route::delete('/chatbot/clear', [ChatBotController::class, 'clearHistory']);
});

// Chatbot admin routes - only for admins (using web middleware for CSRF)
Route::middleware(['web', 'auth', 'role:admin'])->group(function () {
    Route::post('/chatbot/test', [ChatBotController::class, 'testConnection']);
});