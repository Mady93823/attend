<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics for Flutter app
     */
    public function stats(Request $request)
    {
        try {
            // Get counts for dashboard
            $totalStudents = Student::count();
            $todayDate = Carbon::today()->toDateString();
            
            // Today's attendance statistics
            $presentToday = Attendance::where('date', $todayDate)
                ->where('status', 'present')
                ->distinct('student_id')
                ->count('student_id');
            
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
            
            // Weekly attendance trend (last 7 days)
            $weeklyStats = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i)->toDateString();
                $dayName = Carbon::parse($date)->format('D');
                
                $presentCount = Attendance::where('date', $date)
                    ->where('status', 'present')
                    ->distinct('student_id')
                    ->count('student_id');
                
                $weeklyStats[] = [
                    'date' => $date,
                    'day' => $dayName,
                    'present' => $presentCount,
                    'percentage' => $totalStudents > 0 
                        ? round(($presentCount / $totalStudents) * 100, 2) 
                        : 0
                ];
            }
            
            // Recent attendance summary (last 5 days)
            $recentDays = [];
            for ($i = 4; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dateString = $date->toDateString();
                
                // Skip weekends
                if ($date->isWeekend()) {
                    continue;
                }
                
                $presentCount = Attendance::where('date', $dateString)
                    ->where('status', 'present')
                    ->distinct('student_id')
                    ->count('student_id');
                
                $recentDays[] = [
                    'date' => $dateString,
                    'formatted_date' => $date->format('M d'),
                    'day' => $date->format('l'),
                    'present' => $presentCount,
                    'absent' => $totalStudents - $presentCount,
                    'percentage' => $totalStudents > 0 
                        ? round(($presentCount / $totalStudents) * 100, 2) 
                        : 0
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'today' => $todayStats,
                    'departments' => $departmentStats,
                    'weekly_trend' => $weeklyStats,
                    'recent_days' => $recentDays,
                    'total_students' => $totalStudents,
                    'last_updated' => Carbon::now()->toISOString(),
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}