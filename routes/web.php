<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentDeleteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\YearController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentBatchController;
use App\Http\Controllers\AcademicPeriodController;

// Public routes - Homepage shows attendance table
Route::get('/', [AttendanceController::class, 'homepage'])->name('homepage');

// Admin redirect
Route::get('/admin', function () {
    return redirect('/dashboard');
});

// Public attendance view
Route::get('/attendance', [AttendanceController::class, 'publicView'])->name('attendance.public');

// Authentication routes (provided by Laravel Breeze)
require __DIR__.'/auth.php';

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Student management (admin and leader)
    Route::middleware(['role:admin|leader'])->group(function () {
        Route::delete('/students/bulk-delete', [StudentDeleteController::class, 'bulkDelete'])->name('students.bulk-delete');
        Route::post('/students/bulk-import', [StudentController::class, 'bulkImport'])->name('students.bulk-import');
        Route::get('/students/department/{department}/years', [StudentController::class, 'getDepartmentYears'])->name('students.department.years');
        Route::get('/students/demo-excel', [StudentController::class, 'downloadDemoExcel'])->name('students.demo-excel');
        Route::get('/demo_student_data.xlsx', function () {
            $filePath = base_path('demo_student_data.xlsx');
            if (!file_exists($filePath)) {
                abort(404, 'Demo file not found');
            }
            return response()->download($filePath, 'student_import_template.xlsx');
        })->name('demo.excel.direct');
        Route::resource('students', StudentController::class)->except(['destroy']);
        Route::delete('/students/{student}', [StudentDeleteController::class, 'destroy'])->name('students.destroy');
        
        // Department management
        Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/bulk-delete', [DepartmentController::class, 'bulkDelete'])->name('departments.bulk-delete');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

        // Student Batch management
        Route::resource('student-batches', StudentBatchController::class);
        Route::post('/student-batches/{studentBatch}/promote', [StudentBatchController::class, 'promote'])->name('student-batches.promote');

        // Academic Period management
        Route::resource('academic-periods', AcademicPeriodController::class);
        Route::post('/academic-periods/{academicPeriod}/set-current', [AcademicPeriodController::class, 'setCurrent'])->name('academic-periods.set-current');
        Route::post('/academic-periods/{academicPeriod}/create-next', [AcademicPeriodController::class, 'createNext'])->name('academic-periods.create-next');

// Years management routes (admin and leader)
Route::get('/years', [YearController::class, 'index'])->name('years.index');
Route::post('/years', [YearController::class, 'store'])->name('years.store');
Route::delete('/years/{year}', [YearController::class, 'destroy'])->name('years.destroy');
Route::get('/years/{year}/statistics', [YearController::class, 'statistics'])->name('years.statistics');
    });
    
    // AJAX route for students (for attendance creation)
    Route::middleware(['role:admin|leader'])->get('/ajax/students', function (\Illuminate\Http\Request $request) {
        $query = \App\Models\Student::query();
        
        // Filter by department if provided
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        }
        
        // Filter by year if provided
        if ($request->has('year') && $request->year) {
            $query->where('year', $request->year);
        }
        
        $departments = \App\Models\Department::active()->pluck('name')->sort();
        
        // Get the date for attendance lookup (default to today)
        $date = $request->get('date', now()->toDateString());
        
        // Load students with their attendance for the specified date
        $students = $query->with(['attendances' => function($query) use ($date) {
            $query->where('date', $date);
        }])->orderBy('name')->get();
        
        // Transform the data to include attendance status
        $studentsWithAttendance = $students->map(function($student) {
            $attendance = $student->attendances->first();
            return [
                'id' => $student->id,
                'name' => $student->name,
                'roll_number' => $student->roll_number,
                'department' => is_object($student->department) ? $student->department->name : $student->department,
                'year' => $student->year,
                'attendance_status' => $attendance ? $attendance->status : null
            ];
        });
        
        return response()->json($studentsWithAttendance);
    })->name('ajax.students');
    
    // AJAX route for checking attendance status
    Route::middleware(['role:admin|leader'])->get('/ajax/attendance-status', function (\Illuminate\Http\Request $request) {
        $department = $request->get('department');
        $year = $request->get('year');
        $date = $request->get('date', now()->toDateString());
        
        if (!$department || !$year) {
            return response()->json(['hasAttendance' => false, 'message' => 'Department and year required']);
        }
        
        // Check if any attendance exists for the given department, year, and date
        $hasAttendance = \App\Models\Attendance::whereHas('student', function($query) use ($department, $year) {
            $query->whereHas('department', function($q) use ($department) {
                $q->where('name', $department);
            })->where('year', $year);
        })->where('date', $date)->exists();
        
        return response()->json(['hasAttendance' => $hasAttendance]);
    })->name('ajax.attendance-status');
    
    // Attendance management
    Route::prefix('attendance')->name('attendance.')->group(function () {
        // View attendance (all authenticated users)
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        
        // Create/edit attendance (admin and leader)
        Route::middleware(['role:admin|leader'])->group(function () {
            Route::get('/create', [AttendanceController::class, 'create'])->name('create');
            Route::post('/', [AttendanceController::class, 'store'])->name('store');
            Route::get('/{attendance}/edit', [AttendanceController::class, 'edit'])->name('edit');
            Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
        });
        
        // Edit past attendance (admin only)
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/past', [AttendanceController::class, 'pastIndex'])->name('past.index');
            Route::get('/past/{date}/edit', [AttendanceController::class, 'pastEdit'])->name('past.edit');
            Route::put('/past/{date}', [AttendanceController::class, 'pastUpdate'])->name('past.update');
        });
    });
    
    // Reports and analytics (admin and leader)
    Route::middleware(['role:admin|leader'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/all', [ReportController::class, 'all'])->name('reports.all');
    });
    
    // Public student history page
    Route::get('/student/{student}/history', [AttendanceController::class, 'studentHistory'])->name('student.history');
    
    // Continue with admin-only routes
    Route::middleware(['role:admin|leader'])->group(function () {
        Route::get('/reports/student/{student}', [ReportController::class, 'student'])->name('reports.student');
        Route::get('/reports/department/{department}', [ReportController::class, 'department'])->name('reports.department');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/reports/export/all', [ReportController::class, 'export'])->name('reports.export.all');
        Route::get('/reports/export/department', [ReportController::class, 'export'])->name('reports.export.department');
        Route::get('/reports/export/student', [ReportController::class, 'export'])->name('reports.export.student');
    });
    
    // Attendance logs (admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/logs', [AttendanceController::class, 'logs'])->name('logs.index');
    });
    
    // Settings (all authenticated users)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::put('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.preferences.update');
    
    // College settings (admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::put('/settings/college-start-date', [SettingsController::class, 'updateCollegeStartDate'])->name('settings.college-start-date.update');
        Route::put('/settings/dashboard', [SettingsController::class, 'updateDashboardSettings'])->name('settings.dashboard.update');
        Route::put('/settings/semester', [SettingsController::class, 'updateSemesterSettings'])->name('settings.semester.update');
        Route::put('/settings/semester/close', [SettingsController::class, 'closeSemester'])->name('settings.semester.close');
        Route::put('/settings/chatbot', [SettingsController::class, 'updateChatbotSettings'])->name('settings.chatbot.update');
    });
});
