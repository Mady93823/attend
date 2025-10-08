<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YearController extends Controller
{
    /**
     * Display a listing of the academic years.
     */
    public function index()
    {
        // Get all unique years from students table
        $years = Student::select('year')
            ->distinct()
            ->whereNotNull('year')
            ->orderBy('year')
            ->pluck('year')
            ->map(function($year) {
                return [
                    'year' => $year,
                    'student_count' => Student::where('year', $year)->count()
                ];
            });

        // Get available year options (1-5)
        $availableYears = collect(range(1, 5))->map(function($year) {
            return [
                'year' => $year,
                'exists' => Student::where('year', $year)->exists()
            ];
        });

        return view('years.index', compact('years', 'availableYears'));
    }

    /**
     * Store a newly created academic year.
     */
    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:1|max:10|unique:students,year'
        ]);

        // Create a placeholder student entry to establish the year
        // This will be removed when actual students are added
        try {
            DB::beginTransaction();
            
            // Check if year already exists
            $existingYear = Student::where('year', $request->year)->exists();
            
            if ($existingYear) {
                return back()->with('error', 'Academic Year ' . $request->year . ' already exists.');
            }

            // For now, we'll just validate the year exists when students are added
            // No need to create placeholder records
            
            DB::commit();
            return back()->with('success', 'Academic Year ' . $request->year . ' is now available for student registration.');
            
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to create academic year: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified academic year.
     */
    public function destroy($year)
    {
        try {
            DB::beginTransaction();
            
            // Check if there are students in this year
            $studentCount = Student::where('year', $year)->count();
            
            if ($studentCount > 0) {
                return back()->with('error', 'Cannot delete Academic Year ' . $year . '. There are ' . $studentCount . ' students enrolled in this year.');
            }
            
            // If no students, the year will automatically be removed from the list
            DB::commit();
            return back()->with('success', 'Academic Year ' . $year . ' has been removed.');
            
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to delete academic year: ' . $e->getMessage());
        }
    }

    /**
     * Get year statistics.
     */
    public function statistics($year)
    {
        $students = Student::where('year', $year)->get();
        
        $stats = [
            'total_students' => $students->count(),
            'departments' => $students->groupBy('department')->map->count(),
            'attendance_rate' => 0 // This would require attendance calculation
        ];

        return response()->json($stats);
    }
}