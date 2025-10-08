<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Setting;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class AttendanceController extends Controller
{
    /**
     * Display the public homepage with scrollable attendance table.
     */
    public function homepage(Request $request)
    {
        // Get dates from current semester start date to today for the scrollable table in descending order (most recent first)
        $semesterStartDate = Carbon::parse(Setting::getCurrentSemesterStartDate());
        $semesterEndDate = Carbon::parse(Setting::getCurrentSemesterEndDate());
        $today = Carbon::today();
        
        // Use semester dates, but don't go beyond today
        $startDate = $semesterStartDate;
        $endDate = $today->lessThan($semesterEndDate) ? $today : $semesterEndDate;
        
        $dates = collect();
        $currentDate = $endDate->copy();
        
        // Generate dates from end date back to start date
        while ($currentDate->greaterThanOrEqualTo($startDate)) {
            $dates->push($currentDate->toDateString());
            $currentDate->subDay();
        }
        
        $department = $request->department;
        $year = $request->year;
        $search = $request->search;
        
        $query = Student::query();
        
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
        
        // Filter by search term if provided
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%");
            });
        }
        
        // Get students with their attendance for all dates (filtered by current semester)
        $students = $query->with(['attendances' => function($query) use ($dates) {
            $query->whereIn(DB::raw('DATE(date)'), $dates)
                  ->currentSemester(); // Filter by current semester
        }, 'department'])->orderBy('name')->get();
        
        // Transform data for the view
        $attendanceData = $students->map(function($student, $index) use ($dates) {
            $studentData = [
                'sno' => $index + 1,
                'id' => $student->id,
                'name' => $student->name,
                'roll_number' => $student->roll_number,
                'department' => is_object($student->department) ? $student->department->name : $student->department,
                'year' => $student->year,
                'dates' => []
            ];
            
            // Add attendance status for each date
            foreach ($dates as $date) {
                $dateCarbon = Carbon::parse($date);
                $attendance = $student->attendances->filter(function($att) use ($date) {
                    return Carbon::parse($att->date)->format('Y-m-d') === $date;
                })->first();
                
                // Check if it's a weekend (Saturday or Sunday) - force 'leave' for weekends
                if ($dateCarbon->isSaturday() || $dateCarbon->isSunday()) {
                    $studentData['dates'][$date] = 'leave';
                } elseif ($attendance) {
                    $studentData['dates'][$date] = $attendance->status;
                } else {
                    if ($dateCarbon->isPast() || $dateCarbon->isToday()) {
                        $studentData['dates'][$date] = 'not_recorded';
                    } else {
                        $studentData['dates'][$date] = null; // Future dates
                    }
                }
            }
            
            return $studentData;
        });
        
        // Get unique departments for filter dropdown
        $departments = \App\Models\Department::active()->pluck('name');
        
        // Create response with cache prevention headers
        $response = response()->view('homepage', [
            'students' => $attendanceData,
            'dates' => $dates,
            'departments' => $departments,
            'selectedDepartment' => $department,
            'selectedYear' => $year,
            'search' => $search,
            'collegeStartDate' => $startDate,
            'dateRangeText' => $startDate->format('F j, Y') . ' to ' . $endDate->format('F j, Y'),
            'timestamp' => time() // Cache-busting timestamp
        ]);
        
        // Add headers to prevent caching and ensure fresh data on every refresh
        $response->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
        $response->header('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT');
        
        return $response;
    }
    
    /**
     * Show individual student attendance history
     */
    public function studentHistory(Student $student)
    {
        // Get all attendance records for this student
        $attendances = $student->attendances()
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy(function($attendance) {
                return Carbon::parse($attendance->date)->format('Y-m');
            });

        // Calculate statistics
        $totalDays = $student->attendances()->count();
        $presentDays = $student->attendances()->where('status', 'present')->count();
        $absentDays = $totalDays - $presentDays;
        $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

        // Get monthly statistics
        $monthlyStats = [];
        foreach ($attendances as $month => $monthAttendances) {
            $monthTotal = $monthAttendances->count();
            $monthPresent = $monthAttendances->where('status', 'present')->count();
            $monthAbsent = $monthTotal - $monthPresent;
            $monthPercentage = $monthTotal > 0 ? round(($monthPresent / $monthTotal) * 100, 2) : 0;
            
            $monthlyStats[$month] = [
                'total' => $monthTotal,
                'present' => $monthPresent,
                'absent' => $monthAbsent,
                'percentage' => $monthPercentage,
                'month_name' => Carbon::createFromFormat('Y-m', $month)->format('F Y')
            ];
        }

        // Get recent attendance (last 30 days within current semester)
        $recentAttendances = $student->attendances()
            ->currentSemester()
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        return view('student-history', compact(
            'student', 
            'attendances', 
            'totalDays', 
            'presentDays', 
            'absentDays', 
            'attendancePercentage',
            'monthlyStats',
            'recentAttendances'
        ));
    }
    
    /**
     * Display the public view of today's attendance.
     */
    public function publicView(Request $request)
    {
        $date = Carbon::today()->toDateString();
        $department = $request->department;
        $year = $request->year;
        $search = $request->search;
        
        $query = Student::query();
        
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
        
        // Filter by search term if provided
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        // Get students with their attendance status for today (filtered by current semester)
        $students = $query->with(['attendances' => function($query) use ($date) {
            $query->where('date', $date)
                  ->currentSemester(); // Filter by current semester
        }])->orderBy('name')->get();
        
        // Transform data for the view
        $attendanceData = $students->map(function($student) {
            $attendance = $student->attendances->first();
            return [
                'id' => $student->student_id,
                'name' => $student->name,
                'department' => is_object($student->department) ? $student->department->name : $student->department,
                'year' => $student->year,
                'status' => $attendance ? $attendance->status : 'absent',
                'time' => $attendance && $attendance->status == 'present' ? 
                    Carbon::parse($attendance->created_at)->format('h:i A') : '-'
            ];
        });
        
        // Get unique departments for filter dropdown
        $departments = \App\Models\Department::active()->pluck('name');
        
        // For API requests, return JSON
        if ($request->expectsJson()) {
            return Response::json([
                'data' => $attendanceData,
                'meta' => [
                    'present' => $attendanceData->where('status', 'present')->count(),
                    'absent' => $attendanceData->where('status', 'absent')->count(),
                    'total' => $attendanceData->count()
                ]
            ]);
        }
        
        // For web requests, return view
        return view('attendance', [
            'departments' => $departments,
            'date' => $date
        ]);
    }
    
    /**
     * Display a listing of the attendances for today.
     */
    public function index(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date)->toDateString() : Carbon::today()->toDateString();
        
        // Get unique departments for filter dropdown
        $departments = Department::active()->orderBy('name')->pluck('name');
        
        // Set first department as default if no department is selected
        $department = $request->department ?: ($departments->isNotEmpty() ? $departments->first() : null);
        
        $query = Student::query();
        
        // Filter by department (now always has a value)
        if ($department) {
            $query->whereHas('department', function($q) use ($department) {
                $q->where('name', $department);
            });
        }
        
        // Get students with their attendance status for the selected date (filtered by current semester)
        $students = $query->with(['attendances' => function($query) use ($date) {
            $query->where('date', $date)
                  ->currentSemester(); // Filter by current semester
        }, 'department'])->orderBy('name')->get();
        
        return view('attendance.index', compact('students', 'departments', 'date', 'department'));
    }

    /**
     * Show the form for creating a new attendance record.
     */
    public function create()
    {
        $date = Carbon::today()->toDateString();
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        
        // Set first department as default
        $defaultDepartment = $departments->isNotEmpty() ? $departments->first() : null;
        
        return view('attendance.create', compact('date', 'departments', 'defaultDepartment'));
    }

    /**
     * Store a newly created attendance record in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'department' => 'required|string',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent',
        ]);
        
        $date = $request->date;
        $userId = Auth::id();
        
        DB::beginTransaction();
        
        try {
            foreach ($request->attendance as $data) {
                $studentId = $data['student_id'];
                $status = $data['status'];
                
                // Check if attendance record already exists for this student and date in current semester
                $attendance = Attendance::where('student_id', $studentId)
                    ->where('date', $date)
                    ->currentSemester() // Filter by current semester
                    ->first();
                
                if ($attendance) {
                    // Update existing record if status is different
                    if ($attendance->status !== $status) {
                        $oldStatus = $attendance->status;
                        $attendance->status = $status;
                        $attendance->recorded_by = $userId;
                        $attendance->save();
                        
                        // Log is automatically created by model event
                    }
                } else {
                    // Create new attendance record
                    Attendance::create([
                        'student_id' => $studentId,
                        'date' => $date,
                        'status' => $status,
                        'recorded_by' => $userId,
                    ]);
                    // Log is automatically created by model event
                }
            }
            
            DB::commit();
            return redirect()->route('attendance.index', ['date' => $date])
                ->with('success', 'Attendance recorded successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error recording attendance: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified attendance.
     */
    public function edit(Attendance $attendance)
    {
        $student = $attendance->student;
        return view('attendance.edit', compact('attendance', 'student'));
    }

    /**
     * Update the specified attendance in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status' => 'required|in:present,absent',
            'edit_reason' => 'required|string|max:255',
        ]);
        
        $oldStatus = $attendance->status;
        $newStatus = $request->status;
        $userId = Auth::id();
        $reason = $request->edit_reason;
        
        DB::beginTransaction();
        
        try {
            // Update attendance status
            $attendance->status = $newStatus;
            $attendance->edit_reason = $reason;
            $attendance->recorded_by = $userId;
            $attendance->save();
            
            // Log is automatically created by model event
            
            DB::commit();
            return redirect()->route('attendance.index', ['date' => $attendance->date])
                ->with('success', 'Attendance updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating attendance: ' . $e->getMessage());
        }
    }

    /**
     * Display a listing of past attendance records for editing (admin only).
     */
    public function pastIndex(Request $request)
    {
        $dates = Attendance::select('date')
            ->currentSemester() // Filter by current semester
            ->distinct()
            ->orderBy('date', 'desc')
            ->limit(30)
            ->pluck('date');
            
        return view('attendance.past-index', compact('dates'));
    }

    /**
     * Show the form for editing attendance for a specific past date.
     */
    public function pastEdit($date)
    {
        $date = Carbon::parse($date)->toDateString();
        $departments = Department::active()->orderBy('name')->pluck('name');
        
        // Get students with their attendance for the selected date (filtered by current semester)
        $students = Student::with(['attendances' => function($query) use ($date) {
            $query->where('date', $date)
                  ->currentSemester(); // Filter by current semester
        }])->orderBy('name')->get();
        
        return view('attendance.past-edit', compact('students', 'departments', 'date'));
    }

    /**
     * Update attendance records for a specific past date.
     */
    public function pastUpdate(Request $request, $date)
    {
        $request->validate([
            'edit_reason' => 'required|string|max:255',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent',
        ]);
        
        $date = Carbon::parse($date)->toDateString();
        $userId = Auth::id();
        $reason = $request->edit_reason;
        
        DB::beginTransaction();
        
        try {
            foreach ($request->attendance as $data) {
                $studentId = $data['student_id'];
                $newStatus = $data['status'];
                
                // Check if attendance record exists for current semester
                $attendance = Attendance::where('student_id', $studentId)
                    ->where('date', $date)
                    ->currentSemester() // Filter by current semester
                    ->first();
                
                if ($attendance) {
                    // Update if status is different
                    if ($attendance->status !== $newStatus) {
                        $oldStatus = $attendance->status;
                        $attendance->status = $newStatus;
                        $attendance->edit_reason = $reason;
                        $attendance->recorded_by = $userId;
                        $attendance->save();
                        
                        // Log is automatically created by model event
                    }
                } else {
                    // Create new record
                    $attendance = Attendance::create([
                        'student_id' => $studentId,
                        'date' => $date,
                        'status' => $newStatus,
                        'recorded_by' => $userId,
                        'edit_reason' => $reason,
                    ]);
                }
            }
            
            DB::commit();
            return redirect()->route('attendance.index', ['date' => $date])
                ->with('success', 'Past attendance updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating attendance: ' . $e->getMessage());
        }
    }

    /**
     * Display attendance logs.
     */
    public function logs(Request $request)
    {
        $query = AttendanceLog::with(['attendance.student', 'editor'])
            ->orderBy('created_at', 'desc');
            
        // Filter by date range if provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            
            $query->whereHas('attendance', function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])
                  ->currentSemester(); // Filter by current semester
            });
        }
        
        // Filter by record type (edited vs created)
        if ($request->filled('filter_type')) {
            if ($request->filter_type === 'edited') {
                // Only show records that were edited (have edit_reason)
                $query->whereHas('attendance', function($q) {
                    $q->whereNotNull('edit_reason');
                });
            } elseif ($request->filter_type === 'created') {
                // Only show initial records (no edit_reason)
                $query->whereHas('attendance', function($q) {
                    $q->whereNull('edit_reason');
                });
            }
        }
        
        // Filter by student name
        if ($request->filled('student_search')) {
            $studentSearch = $request->student_search;
            $query->whereHas('attendance.student', function($q) use ($studentSearch) {
                $q->where('name', 'like', "%{$studentSearch}%")
                  ->orWhere('roll_number', 'like', "%{$studentSearch}%");
            });
        }
        
        // Filter by editor name
        if ($request->filled('editor_search')) {
            $editorSearch = $request->editor_search;
            $query->whereHas('editor', function($q) use ($editorSearch) {
                $q->where('name', 'like', "%{$editorSearch}%")
                  ->orWhere('email', 'like', "%{$editorSearch}%");
            });
        }
        
        $logs = $query->paginate(20)->appends($request->query());
        
        return view('attendance.logs', compact('logs'));
    }
}