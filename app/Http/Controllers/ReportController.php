<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Display the main reports page.
     */
    public function index(Request $request)
    {
        // Get date range for reports
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();
        
        // Get all departments for dropdowns
        $departments = Department::active()->orderBy('name')->pluck('name');
        
        // Department-wise attendance statistics
        $departmentStats = DB::table('students')
            ->select(
                'departments.id as department_id',
                DB::raw('COALESCE(departments.name, "N/A") as department'),
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(DISTINCT CASE WHEN a.status = "present" THEN a.student_id END) as present_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->groupBy('departments.id', 'departments.name')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total_records > 0 
                    ? round(($item->present_count / $item->total_records) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Year-wise attendance statistics
        $yearStats = DB::table('students')
            ->select(
                'students.year',
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(DISTINCT CASE WHEN a.status = "present" THEN a.student_id END) as present_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->groupBy('students.year')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total_records > 0 
                    ? round(($item->present_count / $item->total_records) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Daily attendance trend
        $dailyTrend = DB::table('attendances')
            ->select(
                'date',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present')
            )
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total > 0 
                    ? round(($item->present / $item->total) * 100, 2) 
                    : 0;
                return $item;
            });
        
        return view('reports.index', compact(
            'departmentStats', 
            'yearStats', 
            'dailyTrend', 
            'startDate', 
            'endDate',
            'departments'
        ));
    }

    /**
     * Display all attendance reports with comprehensive statistics.
     */
    public function all(Request $request)
    {
        // Get date range for reports
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();
        
        // Department-wise attendance statistics
        $departmentStats = DB::table('students')
            ->select(
                'departments.id as department_id',
                DB::raw('COALESCE(departments.name, "N/A") as department'),
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(DISTINCT CASE WHEN a.status = "present" THEN a.student_id END) as present_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->groupBy('departments.id', 'departments.name')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total_records > 0 
                    ? round(($item->present_count / $item->total_records) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Year-wise attendance statistics
        $yearStats = DB::table('students')
            ->select(
                'students.year',
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(DISTINCT CASE WHEN a.status = "present" THEN a.student_id END) as present_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->groupBy('students.year')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total_records > 0 
                    ? round(($item->present_count / $item->total_records) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Daily attendance trend
        $dailyTrend = DB::table('attendances')
            ->select(
                'date',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present')
            )
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total > 0 
                    ? round(($item->present / $item->total) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Calculate summary statistics
        $totalStudents = Student::count();
        $totalRecords = DB::table('attendances')
            ->whereBetween('date', [$startDate, $endDate])
            ->count();
        $presentCount = DB::table('attendances')
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 'present')
            ->count();
        $absentCount = $totalRecords - $presentCount;
        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 2) : 0;
        
        $stats = [
            'totalStudents' => $totalStudents,
            'presentCount' => $presentCount,
            'absentCount' => $absentCount,
            'totalCount' => $totalRecords,
            'attendanceRate' => $attendanceRate
        ];
        
        // Format dates for the view
        $defaultStartDate = $startDate->format('Y-m-d');
        $defaultEndDate = $endDate->format('Y-m-d');
        
        // Get all departments for dropdowns
        $departments = Department::active()->orderBy('name')->pluck('name');
        
        return view('reports.all', compact(
            'departmentStats', 
            'yearStats', 
            'dailyTrend', 
            'startDate', 
            'endDate',
            'defaultStartDate',
            'defaultEndDate',
            'departments',
            'stats'
        ));
    }

    /**
     * Display attendance report for a specific student.
     */
    public function student(Student $student, Request $request)
    {
        // Get date range for reports
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();
        
        // Get attendance records for the student within date range
        $attendanceRecords = $student->attendances()
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();
        
        // Calculate statistics
        $totalDays = $attendanceRecords->count();
        $presentDays = $attendanceRecords->where('status', 'present')->count();
        $absentDays = $attendanceRecords->where('status', 'absent')->count();
        $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        
        // Monthly attendance trend
        $monthlyTrend = $attendanceRecords
            ->groupBy(function($date) {
                return Carbon::parse($date->date)->format('Y-m');
            })
            ->map(function($group) {
                $month = Carbon::parse($group->first()->date)->format('M Y');
                $total = $group->count();
                $present = $group->where('status', 'present')->count();
                $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
                
                return [
                    'month' => $month,
                    'total' => $total,
                    'present' => $present,
                    'absent' => $total - $present,
                    'percentage' => $percentage
                ];
            })
            ->values();
        
        // Create summary for the view
        $stats = [
            'totalDays' => $totalDays,
            'presentCount' => $presentDays,
            'absentCount' => $absentDays,
            'attendanceRate' => $percentage
        ];
        
        return view('reports.student', compact(
            'student', 
            'attendanceRecords', 
            'totalDays', 
            'presentDays', 
            'absentDays', 
            'percentage', 
            'monthlyTrend', 
            'startDate', 
            'endDate',
            'stats'
        ));
    }

    /**
     * Display attendance report for a specific department.
     */
    public function department($department, Request $request)
    {
        // Get date range for reports
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();
        
        // Get students in the department with pagination
        $studentsQuery = Student::whereHas('department', function($query) use ($department) {
            $query->where('name', $department);
        });
        
        $students = $studentsQuery->get();
        $studentIds = $students->pluck('id')->toArray();
        
        // Get attendance statistics for each student
        $studentStatsData = [];
        foreach ($students as $student) {
            $attendanceRecords = $student->attendances()
                ->whereBetween('date', [$startDate, $endDate])
                ->get();
            
            $totalDays = $attendanceRecords->count();
            $presentDays = $attendanceRecords->where('status', 'present')->count();
            $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
            
            $studentStatsData[] = [
                'id' => $student->id,
                'name' => $student->name,
                'roll_number' => $student->roll_number,
                'year' => $student->year,
                'presentCount' => $presentDays,
                'absentCount' => $totalDays - $presentDays,
                'totalCount' => $totalDays,
                'attendanceRate' => $percentage
            ];
        }
        
        // Sort by attendance percentage (descending)
        usort($studentStatsData, function($a, $b) {
            return $b['attendanceRate'] <=> $a['attendanceRate'];
        });
        
        // Convert to collection and paginate manually
        $perPage = 10; // Number of students per page
        $currentPage = request()->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $itemsForCurrentPage = array_slice($studentStatsData, $offset, $perPage);
        
        $studentStats = new \Illuminate\Pagination\LengthAwarePaginator(
            $itemsForCurrentPage,
            count($studentStatsData),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
        
        // Daily attendance trend for the department
        $dailyTrend = DB::table('attendances')
            ->select(
                'date',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present')
            )
            ->whereIn('student_id', $studentIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total > 0 
                    ? round(($item->present / $item->total) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Calculate year-wise statistics for the department
        $yearStats = [];
        $years = $students->pluck('year')->unique()->sort();
        
        foreach ($years as $year) {
            $yearStudentIds = $students->where('year', $year)->pluck('id')->toArray();
            
            $yearTotalRecords = DB::table('attendances')
                ->whereIn('student_id', $yearStudentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->count();
            
            $yearPresentCount = DB::table('attendances')
                ->whereIn('student_id', $yearStudentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'present')
                ->count();
            
            $yearAbsentCount = $yearTotalRecords - $yearPresentCount;
            $yearAttendanceRate = $yearTotalRecords > 0 ? round(($yearPresentCount / $yearTotalRecords) * 100, 2) : 0;
            
            $yearStats[$year] = [
                'totalStudents' => count($students->where('year', $year)),
                'presentCount' => $yearPresentCount,
                'absentCount' => $yearAbsentCount,
                'totalCount' => $yearTotalRecords,
                'attendanceRate' => $yearAttendanceRate
            ];
        }
        
        // Calculate date-wise statistics for the department
        $dateStats = [];
        $dateWiseData = DB::table('attendances')
            ->select(
                'date',
                DB::raw('COUNT(*) as totalCount'),
                DB::raw('SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as presentCount')
            )
            ->whereIn('student_id', $studentIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();
        
        foreach ($dateWiseData as $data) {
            $absentCount = $data->totalCount - $data->presentCount;
            $attendanceRate = $data->totalCount > 0 ? round(($data->presentCount / $data->totalCount) * 100, 2) : 0;
            
            $dateStats[$data->date] = [
                'presentCount' => (int)$data->presentCount,
                'absentCount' => (int)$absentCount,
                'totalCount' => (int)$data->totalCount,
                'attendanceRate' => $attendanceRate
            ];
        }
        
        // If no attendance data exists, create an empty array to prevent view errors
        if (empty($dateStats)) {
            $dateStats = [];
        }
        
        // Calculate summary statistics for the department
        $totalStudents = count($students);
        $totalRecords = DB::table('attendances')
            ->whereIn('student_id', $studentIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->count();
        $presentCount = DB::table('attendances')
            ->whereIn('student_id', $studentIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 'present')
            ->count();
        $absentCount = $totalRecords - $presentCount;
        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 2) : 0;
        
        $stats = [
            'totalStudents' => $totalStudents,
            'presentCount' => $presentCount,
            'absentCount' => $absentCount,
            'totalCount' => $totalRecords,
            'attendanceRate' => $attendanceRate
        ];
        
        // Get all departments for dropdowns
        $departments = Department::active()->orderBy('name')->pluck('name');
        
        // Set default dates for the view
        $defaultStartDate = $startDate->format('Y-m-d');
        $defaultEndDate = $endDate->format('Y-m-d');
        
        return view('reports.department', compact(
            'department', 
            'studentStats', 
            'dailyTrend', 
            'startDate', 
            'endDate',
            'stats',
            'departments',
            'defaultStartDate',
            'defaultEndDate',
            'yearStats',
            'dateStats'
        ));
    }

    /**
     * Export attendance data as PDF or CSV.
     */
    public function export(Request $request)
    {
        // Auto-detect export type from route name if not provided
        $routeName = $request->route()->getName();
        $exportType = $request->export_type;
        
        if (!$exportType && $routeName) {
            if (str_contains($routeName, 'export.all')) {
                $exportType = 'all';
            } elseif (str_contains($routeName, 'export.department')) {
                $exportType = 'department';
            } elseif (str_contains($routeName, 'export.student')) {
                $exportType = 'student';
            }
        }
        
        $request->validate([
            'export_type' => 'nullable|in:department,student,all',
            'format' => 'nullable|in:pdf,csv',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $exportType = $exportType ?: 'all';
        $format = $request->format ?: 'pdf';
        
        switch ($exportType) {
            case 'department':
                $department = $request->department;
                return $format === 'csv' 
                    ? $this->exportDepartmentCSV($department, $startDate, $endDate)
                    : $this->exportDepartmentReport($department, $startDate, $endDate);
                
            case 'student':
                $studentId = $request->student_id;
                return $format === 'csv'
                    ? $this->exportStudentCSV($studentId, $startDate, $endDate)
                    : $this->exportStudentReport($studentId, $startDate, $endDate);
                
            case 'all':
                return $format === 'csv'
                    ? $this->exportAllCSV($startDate, $endDate)
                    : $this->exportAllReport($startDate, $endDate);
                
            default:
                return redirect()->back()->with('error', 'Invalid export type.');
        }
    }
    
    /**
     * Export department attendance report as PDF.
     */
    private function exportDepartmentReport($department, $startDate, $endDate)
    {
        // Get students in the department
        $students = Student::whereHas('department', function($query) use ($department) {
            $query->where('name', $department);
        })->get();
        $studentIds = $students->pluck('id')->toArray();
        
        // Get attendance statistics for each student
        $studentStats = [];
        foreach ($students as $student) {
            $attendanceRecords = $student->attendances()
                ->whereBetween('date', [$startDate, $endDate])
                ->get();
            
            $totalDays = $attendanceRecords->count();
            $presentDays = $attendanceRecords->where('status', 'present')->count();
            $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
            
            $studentStats[] = [
                'name' => $student->name,
                'roll_number' => $student->roll_number,
                'year' => $student->year,
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $totalDays - $presentDays,
                'percentage' => $percentage
            ];
        }
        
        // Sort by attendance percentage (descending)
        usort($studentStats, function($a, $b) {
            return $b['percentage'] <=> $a['percentage'];
        });
        
        $data = [
            'title' => "Attendance Report - {$department} Department",
            'date_range' => "From {$startDate->format('d M Y')} to {$endDate->format('d M Y')}",
            'students' => $studentStats,
        ];
        
        $pdf = PDF::loadView('reports.pdf.department', $data);
        return $pdf->download("attendance_report_{$department}_" . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Export student attendance report as PDF.
     */
    private function exportStudentReport($studentId, $startDate, $endDate)
    {
        $student = Student::findOrFail($studentId);
        
        // Get attendance records for the student within date range
        $attendanceRecords = $student->attendances()
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();
        
        // Calculate statistics
        $totalDays = $attendanceRecords->count();
        $presentDays = $attendanceRecords->where('status', 'present')->count();
        $absentDays = $attendanceRecords->where('status', 'absent')->count();
        $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        
        $data = [
            'title' => "Attendance Report - {$student->name}",
            'date_range' => "From {$startDate->format('d M Y')} to {$endDate->format('d M Y')}",
            'student' => $student,
            'records' => $attendanceRecords,
            'stats' => [
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'percentage' => $percentage
            ]
        ];
        
        $pdf = PDF::loadView('reports.pdf.student', $data);
        return $pdf->download("attendance_report_{$student->roll_number}_" . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Export all attendance data as PDF.
     */
    private function exportAllReport($startDate, $endDate)
    {
        // Department-wise attendance statistics
        $departmentStats = DB::table('students')
            ->select(
                DB::raw('COALESCE(departments.name, "N/A") as department'),
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->groupBy('departments.id', 'departments.name')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total_records > 0 
                    ? round(($item->present_count / $item->total_records) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Year-wise attendance statistics
        $yearStats = DB::table('students')
            ->select(
                'students.year',
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->groupBy('students.year')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total_records > 0 
                    ? round(($item->present_count / $item->total_records) * 100, 2) 
                    : 0;
                return $item;
            });
        
        $data = [
            'title' => "Attendance Report - All Departments",
            'date_range' => "From {$startDate->format('d M Y')} to {$endDate->format('d M Y')}",
            'department_stats' => $departmentStats,
            'year_stats' => $yearStats
        ];
        
        $pdf = PDF::loadView('reports.pdf.all', $data);
        return $pdf->download("attendance_report_all_" . date('Y-m-d') . '.pdf');
    }

    /**
     * Export department attendance report as CSV.
     */
    private function exportDepartmentCSV($department, $startDate, $endDate)
    {
        // Get students in the department
        $students = Student::whereHas('department', function($query) use ($department) {
            $query->where('name', $department);
        })->get();
        
        // Get attendance statistics for each student
        $studentStats = [];
        foreach ($students as $student) {
            $attendanceRecords = $student->attendances()
                ->whereBetween('date', [$startDate, $endDate])
                ->get();
            
            $totalDays = $attendanceRecords->count();
            $presentDays = $attendanceRecords->where('status', 'present')->count();
            $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
            
            $studentStats[] = [
                'Name' => $student->name,
                'Roll Number' => $student->roll_number,
                'Year' => $student->year,
                'Total Days' => $totalDays,
                'Present Days' => $presentDays,
                'Absent Days' => $totalDays - $presentDays,
                'Attendance Percentage' => $percentage . '%'
            ];
        }
        
        // Sort by attendance percentage (descending)
        usort($studentStats, function($a, $b) {
            return (float)str_replace('%', '', $b['Attendance Percentage']) <=> (float)str_replace('%', '', $a['Attendance Percentage']);
        });
        
        return $this->generateCSV($studentStats, "attendance_report_{$department}_" . date('Y-m-d') . '.csv');
    }

    /**
     * Export student attendance report as CSV.
     */
    private function exportStudentCSV($studentId, $startDate, $endDate)
    {
        $student = Student::findOrFail($studentId);
        
        // Get attendance records for the student within date range
        $attendanceRecords = $student->attendances()
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();
        
        $csvData = [];
        foreach ($attendanceRecords as $record) {
            $csvData[] = [
                'Date' => $record->date,
                'Status' => ucfirst($record->status),
                'Recorded By' => $record->recordedBy ? $record->recordedBy->name : 'System',
                'Recorded At' => $record->created_at->format('Y-m-d H:i:s')
            ];
        }
        
        // Add summary row
        $totalDays = $attendanceRecords->count();
        $presentDays = $attendanceRecords->where('status', 'present')->count();
        $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        
        $csvData[] = ['', '', '', ''];
        $csvData[] = ['Summary', '', '', ''];
        $csvData[] = ['Total Days', $totalDays, '', ''];
        $csvData[] = ['Present Days', $presentDays, '', ''];
        $csvData[] = ['Absent Days', $totalDays - $presentDays, '', ''];
        $csvData[] = ['Attendance Percentage', $percentage . '%', '', ''];
        
        return $this->generateCSV($csvData, "attendance_report_{$student->roll_number}_" . date('Y-m-d') . '.csv');
    }

    /**
     * Export all attendance data as CSV.
     */
    private function exportAllCSV($startDate, $endDate)
    {
        // Department-wise attendance statistics
        $departmentStats = DB::table('students')
            ->select(
                DB::raw('COALESCE(departments.name, "N/A") as department'),
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->groupBy('departments.id', 'departments.name')
            ->get();
        
        $csvData = [];
        $csvData[] = ['Department', 'Total Students', 'Total Records', 'Present Count', 'Attendance Percentage'];
        
        foreach ($departmentStats as $stat) {
            $percentage = $stat->total_records > 0 
                ? round(($stat->present_count / $stat->total_records) * 100, 2) 
                : 0;
            
            $csvData[] = [
                $stat->department,
                $stat->total_students,
                $stat->total_records,
                $stat->present_count,
                $percentage . '%'
            ];
        }
        
        // Add year-wise statistics
        $yearStats = DB::table('students')
            ->select(
                'students.year',
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(a.id) as total_records'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present_count')
            )
            ->leftJoin('attendances as a', function($join) use ($startDate, $endDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->whereBetween('a.date', [$startDate, $endDate]);
            })
            ->groupBy('students.year')
            ->get();
        
        $csvData[] = ['', '', '', '', ''];
        $csvData[] = ['Year', 'Total Students', 'Total Records', 'Present Count', 'Attendance Percentage'];
        
        foreach ($yearStats as $stat) {
            $percentage = $stat->total_records > 0 
                ? round(($stat->present_count / $stat->total_records) * 100, 2) 
                : 0;
            
            $csvData[] = [
                $stat->year . ' Year',
                $stat->total_students,
                $stat->total_records,
                $stat->present_count,
                $percentage . '%'
            ];
        }
        
        return $this->generateCSV($csvData, "attendance_report_all_" . date('Y-m-d') . '.csv');
    }

    /**
     * Generate CSV file from data array.
     */
    private function generateCSV($data, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}