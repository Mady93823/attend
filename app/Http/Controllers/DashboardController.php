<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with attendance statistics.
     */
    public function index()
    {
        // Get configurable settings
        $settings = Setting::first();
        $topPerformersThreshold = $settings->top_performers_threshold ?? 85;
        $needAttentionThreshold = $settings->need_attention_threshold ?? 75;
        $longAbsentDays = $settings->long_absent_days ?? 3;
        $frequentBunkersThreshold = $settings->frequent_bunkers_threshold ?? 3;
        
        // Get counts for dashboard
        $totalStudents = Student::count();
        $todayDate = Carbon::today()->toDateString();
        
        // Today's attendance statistics
        // Count unique students who are present today
        $presentToday = Attendance::where('date', $todayDate)
            ->where('status', 'present')
            ->distinct('student_id')
            ->count('student_id');
        
        // Students without attendance records for today are considered absent
        $absentToday = $totalStudents - $presentToday;
        
        $todayStats = [
            'present' => $presentToday,
            'absent' => $absentToday,
            'total' => $totalStudents,
            'percentage' => $totalStudents > 0 
                ? round(($presentToday / $totalStudents) * 100, 2) 
                : 0
        ];
        
        // Department-wise attendance for today
        $departmentStats = DB::table('students')
            ->join('departments', 'students.department_id', '=', 'departments.id')
            ->select('departments.name as department', 
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN a.status = "present" THEN 1 ELSE 0 END) as present'))
            ->leftJoin('attendances as a', function($join) use ($todayDate) {
                $join->on('students.id', '=', 'a.student_id')
                    ->where('a.date', '=', $todayDate);
            })
            ->groupBy('departments.id', 'departments.name')
            ->get()
            ->map(function($item) {
                $item->percentage = $item->total > 0 
                    ? round(($item->present / $item->total) * 100, 2) 
                    : 0;
                return $item;
            });
        
        // Recent attendance logs
        $recentLogs = DB::table('attendance_logs')
            ->join('attendances', 'attendance_logs.attendance_id', '=', 'attendances.id')
            ->join('students', 'attendances.student_id', '=', 'students.id')
            ->join('users', 'attendance_logs.edited_by', '=', 'users.id')
            ->select(
                'attendance_logs.created_at',
                'students.name as student_name',
                'attendances.date',
                'attendance_logs.old_status',
                'attendance_logs.new_status',
                'users.name as edited_by',
                'attendance_logs.reason'
            )
            ->orderBy('attendance_logs.created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($log) {
                $log->created_at = Carbon::parse($log->created_at);
                return $log;
            });

        // Advanced Analytics
        $mostPresentStudents = $this->getMostPresentStudents($topPerformersThreshold);
        $mostAbsentStudents = $this->getMostAbsentStudents($needAttentionThreshold);
        $longAbsentees = $this->getLongAbsentees($longAbsentDays);
        $frequentBunkers = $this->getFrequentBunkers($frequentBunkersThreshold);
        
        return view('dashboard', compact(
            'todayStats', 
            'departmentStats', 
            'recentLogs',
            'mostPresentStudents',
            'mostAbsentStudents', 
            'longAbsentees',
            'frequentBunkers'
        ));
    }

    /**
     * Get top performing students based on configurable threshold
     */
    private function getMostPresentStudents($threshold = 85)
    {
        return DB::table('students')
            ->select(
                'students.id',
                'students.name',
                'students.roll_number',
                DB::raw('COALESCE(departments.name, "N/A") as department'),
                DB::raw('COUNT(CASE WHEN attendances.status = "present" THEN 1 END) as present_count'),
                DB::raw('COUNT(attendances.id) as total_days'),
                DB::raw('ROUND((COUNT(CASE WHEN attendances.status = "present" THEN 1 END) / NULLIF(COUNT(attendances.id), 0)) * 100, 2) as percentage')
            )
            ->leftJoin('attendances', 'students.id', '=', 'attendances.student_id')
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->groupBy('students.id', 'students.name', 'students.roll_number', 'departments.name')
            ->having('total_days', '>', 0)
            ->having('percentage', '>=', $threshold)
            ->orderBy('percentage', 'desc')
            ->orderBy('present_count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get students needing attention based on configurable threshold
     */
    private function getMostAbsentStudents($threshold = 75)
    {
        return DB::table('students')
            ->select(
                'students.id',
                'students.name',
                'students.roll_number',
                DB::raw('COALESCE(departments.name, "N/A") as department'),
                DB::raw('COUNT(CASE WHEN attendances.status = "absent" THEN 1 END) as absent_count'),
                DB::raw('COUNT(attendances.id) as total_days'),
                DB::raw('ROUND((COUNT(CASE WHEN attendances.status = "absent" THEN 1 END) / NULLIF(COUNT(attendances.id), 0)) * 100, 2) as absence_percentage'),
                DB::raw('ROUND((COUNT(CASE WHEN attendances.status = "present" THEN 1 END) / NULLIF(COUNT(attendances.id), 0)) * 100, 2) as attendance_percentage')
            )
            ->leftJoin('attendances', 'students.id', '=', 'attendances.student_id')
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->groupBy('students.id', 'students.name', 'students.roll_number', 'departments.name')
            ->having('total_days', '>', 0)
            ->having('attendance_percentage', '<=', $threshold)
            ->orderBy('attendance_percentage', 'asc')
            ->orderBy('absent_count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get students with more than configurable consecutive absent days
     */
    private function getLongAbsentees($longAbsentDays = 3)
    {
        $students = Student::select('students.*', 'departments.name as department')
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->with(['attendances' => function($query) {
                $query->where('date', '>=', Carbon::now()->subDays(30))
                      ->orderBy('date', 'desc');
            }])->get();

        $longAbsentees = [];
        
        foreach ($students as $student) {
            $attendances = $student->attendances->sortByDesc('date');
            
            if ($attendances->isEmpty()) {
                continue;
            }
            
            $maxConsecutiveAbsent = 0;
            $currentStreak = 0;
            $currentAbsentStreak = 0;
            
            // Calculate max consecutive absences and current streak from most recent
            foreach ($attendances as $index => $attendance) {
                if ($attendance->status === 'absent') {
                    $currentStreak++;
                    $maxConsecutiveAbsent = max($maxConsecutiveAbsent, $currentStreak);
                    
                    // Count current streak from today backwards (only for recent dates)
                    if ($index < 10) { // Only check last 10 attendance records
                        $currentAbsentStreak = ($index === 0) ? 1 : $currentAbsentStreak + 1;
                    }
                } else {
                    $currentStreak = 0;
                    if ($index < 10 && $currentAbsentStreak === $index) {
                        // Reset current streak if we hit a present day in recent records
                        $currentAbsentStreak = 0;
                    }
                }
            }
            
            // Only include students with more than configurable consecutive absent days
            if ($maxConsecutiveAbsent > $longAbsentDays) {
                $longAbsentees[] = [
                    'id' => $student->id,
                    'name' => $student->name,
                    'roll_number' => $student->roll_number,
                    'department' => $student->department ?? 'N/A',
                    'max_consecutive_absent' => $maxConsecutiveAbsent,
                    'current_streak' => $currentAbsentStreak
                ];
            }
        }
        
        // Sort by current streak first (most urgent), then by max consecutive
        usort($longAbsentees, function($a, $b) {
            if ($a['current_streak'] === $b['current_streak']) {
                return $b['max_consecutive_absent'] - $a['max_consecutive_absent'];
            }
            return $b['current_streak'] - $a['current_streak'];
        });
        
        return collect($longAbsentees)->take(10);
    }

    /**
     * Get students who frequently bunk together based on configurable threshold
     */
    private function getFrequentBunkers($frequentBunkersThreshold = 3)
    {
        // Get all absent dates with student information
        $absentDates = DB::table('attendances')
            ->select(
                'attendances.date',
                'attendances.student_id',
                'students.name',
                'students.roll_number',
                DB::raw('COALESCE(departments.name, "N/A") as department')
            )
            ->join('students', 'attendances.student_id', '=', 'students.id')
            ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
            ->where('attendances.status', 'absent')
            ->where('attendances.date', '>=', Carbon::now()->subDays(30))
            ->orderBy('attendances.date', 'desc')
            ->get()
            ->groupBy('date');

        $bunkerPairs = [];
        
        // Find pairs of students who were absent on the same dates
        foreach ($absentDates as $date => $students) {
            if ($students->count() < 2) continue;
            
            $studentsArray = $students->toArray();
            
            // Generate all possible pairs for this date
            for ($i = 0; $i < count($studentsArray); $i++) {
                for ($j = $i + 1; $j < count($studentsArray); $j++) {
                    $student1 = $studentsArray[$i];
                    $student2 = $studentsArray[$j];
                    
                    // Create a consistent pair key (smaller ID first)
                    $pairKey = $student1->student_id < $student2->student_id 
                        ? $student1->student_id . '-' . $student2->student_id
                        : $student2->student_id . '-' . $student1->student_id;
                    
                    if (!isset($bunkerPairs[$pairKey])) {
                        $bunkerPairs[$pairKey] = [
                            'student1' => $student1->student_id < $student2->student_id ? $student1 : $student2,
                            'student2' => $student1->student_id < $student2->student_id ? $student2 : $student1,
                            'count' => 0,
                            'dates' => []
                        ];
                    }
                    
                    $bunkerPairs[$pairKey]['count']++;
                    $bunkerPairs[$pairKey]['dates'][] = $date;
                }
            }
        }
        
        // Filter pairs that bunked together at least the configurable threshold times
        $frequentBunkers = array_filter($bunkerPairs, function($pair) use ($frequentBunkersThreshold) {
            return $pair['count'] >= $frequentBunkersThreshold;
        });
        
        // Sort by frequency (most frequent first)
        uasort($frequentBunkers, function($a, $b) {
            return $b['count'] - $a['count'];
        });
        
        // Format the results
        $result = [];
        foreach (array_slice($frequentBunkers, 0, 10, true) as $pairKey => $pair) {
            $result[] = [
                'pair_key' => $pairKey,
                'student1_name' => $pair['student1']->name,
                'student1_roll' => $pair['student1']->roll_number,
                'student1_department' => $pair['student1']->department,
                'student2_name' => $pair['student2']->name,
                'student2_roll' => $pair['student2']->roll_number,
                'student2_department' => $pair['student2']->department,
                'bunk_count' => $pair['count'],
                'recent_dates' => array_slice($pair['dates'], -5) // Last 5 dates
            ];
        }
        
        return collect($result);
    }
}