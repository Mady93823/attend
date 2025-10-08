<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Get attendance records for Flutter app
     */
    public function index(Request $request)
    {
        try {
            $limit = $request->get('limit', 20);
            $date = $request->get('date');
            $recent = $request->get('recent', false);
            
            $query = Attendance::with(['student.department', 'user'])
                ->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc');
            
            // Filter by specific date if provided
            if ($date) {
                $query->whereDate('date', $date);
            }
            
            // Get recent attendance (last few days) if requested
            if ($recent) {
                $query->where('date', '>=', Carbon::now()->subDays(7)->toDateString());
            }
            
            $attendances = $query->limit($limit)->get();
            
            // Transform data for Flutter app
            $transformedData = $attendances->map(function($attendance) {
                return [
                    'id' => $attendance->id,
                    'date' => $attendance->date,
                    'status' => $attendance->status,
                    'notes' => $attendance->notes,
                    'student' => [
                        'id' => $attendance->student->id,
                        'name' => $attendance->student->name,
                        'roll_number' => $attendance->student->roll_number,
                        'department' => $attendance->student->department ? $attendance->student->department->name : null,
                        'year' => $attendance->student->year,
                    ],
                    'recorded_by' => $attendance->user ? $attendance->user->name : null,
                    'created_at' => $attendance->created_at->toISOString(),
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $transformedData,
                'total' => $attendances->count(),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch attendance records',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Store attendance records from Flutter app
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'date' => 'required|date',
                'attendance_data' => 'required|array',
                'attendance_data.*.student_id' => 'required|exists:students,id',
                'attendance_data.*.status' => 'required|in:present,absent,leave',
                'notes' => 'nullable|string|max:500',
            ]);
            
            $date = $request->date;
            $attendanceData = $request->attendance_data;
            $notes = $request->notes;
            $userId = Auth::id();
            
            // Check if attendance already exists for this date
            $existingAttendance = Attendance::whereDate('date', $date)
                ->whereIn('student_id', collect($attendanceData)->pluck('student_id'))
                ->exists();
            
            if ($existingAttendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Attendance already recorded for some students on this date',
                ], 422);
            }
            
            DB::beginTransaction();
            
            $createdRecords = [];
            foreach ($attendanceData as $data) {
                $attendance = Attendance::create([
                    'student_id' => $data['student_id'],
                    'date' => $date,
                    'status' => $data['status'],
                    'notes' => $notes,
                    'user_id' => $userId,
                    'academic_period' => Setting::getCurrentAcademicPeriod(),
                ]);
                
                $createdRecords[] = $attendance;
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully',
                'data' => [
                    'records_created' => count($createdRecords),
                    'date' => $date,
                ]
            ], 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to record attendance',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get students list for attendance recording
     */
    public function getStudents(Request $request)
    {
        try {
            $department = $request->get('department');
            $year = $request->get('year');
            $search = $request->get('search');
            
            $query = Student::with('department')
                ->orderBy('name');
            
            // Filter by department if provided
            if ($department) {
                $query->whereHas('department', function($q) use ($department) {
                    $q->where('name', $department);
                });
            }
            
            // Filter by year if provided
            if ($year) {
                $query->where('year', $year);
            }
            
            // Search by name or roll number
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('roll_number', 'like', "%{$search}%");
                });
            }
            
            $students = $query->get();
            
            // Transform data for Flutter app
            $transformedData = $students->map(function($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'roll_number' => $student->roll_number,
                    'department' => $student->department ? $student->department->name : null,
                    'year' => $student->year,
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $transformedData,
                'total' => $students->count(),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch students',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get attendance summary for a specific date
     */
    public function getByDate(Request $request, $date)
    {
        try {
            $attendances = Attendance::with(['student.department'])
                ->whereDate('date', $date)
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Transform data
            $transformedData = $attendances->map(function($attendance) {
                return [
                    'id' => $attendance->id,
                    'status' => $attendance->status,
                    'student' => [
                        'id' => $attendance->student->id,
                        'name' => $attendance->student->name,
                        'roll_number' => $attendance->student->roll_number,
                        'department' => $attendance->student->department ? $attendance->student->department->name : null,
                        'year' => $attendance->student->year,
                    ],
                ];
            });
            
            // Calculate summary
            $summary = [
                'total' => $attendances->count(),
                'present' => $attendances->where('status', 'present')->count(),
                'absent' => $attendances->where('status', 'absent')->count(),
                'leave' => $attendances->where('status', 'leave')->count(),
            ];
            
            return response()->json([
                'success' => true,
                'date' => $date,
                'summary' => $summary,
                'data' => $transformedData,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch attendance for date',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}