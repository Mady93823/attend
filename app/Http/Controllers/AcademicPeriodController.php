<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AcademicPeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AcademicPeriod::with(['attendances']);
        
        // Filter by academic year
        if ($request->has('academic_year') && $request->academic_year !== '') {
            $query->where('academic_year', $request->academic_year);
        }
        
        // Filter by semester
        if ($request->has('semester') && $request->semester !== '') {
            $query->where('semester', $request->semester);
        }
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            if ($request->status === 'current') {
                $query->where('is_current', true);
            } elseif ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        $periods = $query->orderBy('academic_year', 'desc')
                        ->orderBy('semester')
                        ->paginate(15);
        
        // Get unique academic years for filter
        $academicYears = AcademicPeriod::select('academic_year')
                                     ->distinct()
                                     ->orderBy('academic_year', 'desc')
                                     ->pluck('academic_year');
        
        // Get current period
        $currentPeriod = AcademicPeriod::current();
        
        return view('academic-periods.index', compact('periods', 'academicYears', 'currentPeriod'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('academic-periods.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'academic_year' => 'required|integer|min:2020|max:' . (date('Y') + 10),
            'semester' => 'required|in:1st,2nd,3rd',
            'period_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'description' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate academic year + semester combination
        $exists = AcademicPeriod::where('academic_year', $request->academic_year)
                               ->where('semester', $request->semester)
                               ->exists();
        
        if ($exists) {
            return back()->withInput()
                        ->withErrors(['semester' => 'This semester already exists for the selected academic year.']);
        }

        try {
            DB::beginTransaction();
            
            $period = AcademicPeriod::create([
                'academic_year' => $request->academic_year,
                'semester' => $request->semester,
                'period_name' => $request->period_name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_current' => false, // New periods are not current by default
                'is_active' => $request->boolean('is_active', true),
                'description' => $request->description,
            ]);
            
            DB::commit();
            
            return redirect()->route('academic-periods.index')
                           ->with('success', 'Academic period created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                        ->with('error', 'Failed to create academic period: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AcademicPeriod $academicPeriod)
    {
        $academicPeriod->load(['attendances.student']);
        
        // Calculate statistics
        $totalAttendances = $academicPeriod->attendances->count();
        $presentCount = $academicPeriod->attendances->where('status', 'present')->count();
        $absentCount = $academicPeriod->attendances->where('status', 'absent')->count();
        $attendanceRate = $totalAttendances > 0 ? round(($presentCount / $totalAttendances) * 100, 2) : 0;
        
        // Get unique students in this period
        $uniqueStudents = $academicPeriod->attendances->pluck('student_id')->unique()->count();
        
        // Daily attendance statistics
        $dailyStats = $academicPeriod->attendances()
                                   ->selectRaw('DATE(date) as attendance_date, 
                                              COUNT(*) as total,
                                              SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present')
                                   ->groupBy('attendance_date')
                                   ->orderBy('attendance_date', 'desc')
                                   ->limit(30)
                                   ->get();
        
        return view('academic-periods.show', compact(
            'academicPeriod', 
            'totalAttendances', 
            'presentCount', 
            'absentCount', 
            'attendanceRate',
            'uniqueStudents',
            'dailyStats'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AcademicPeriod $academicPeriod)
    {
        return view('academic-periods.edit', compact('academicPeriod'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AcademicPeriod $academicPeriod)
    {
        $request->validate([
            'academic_year' => 'required|integer|min:2020|max:' . (date('Y') + 10),
            'semester' => 'required|in:1st,2nd,3rd',
            'period_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'description' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate academic year + semester combination (excluding current record)
        $exists = AcademicPeriod::where('academic_year', $request->academic_year)
                               ->where('semester', $request->semester)
                               ->where('id', '!=', $academicPeriod->id)
                               ->exists();
        
        if ($exists) {
            return back()->withInput()
                        ->withErrors(['semester' => 'This semester already exists for the selected academic year.']);
        }

        try {
            DB::beginTransaction();
            
            $academicPeriod->update([
                'academic_year' => $request->academic_year,
                'semester' => $request->semester,
                'period_name' => $request->period_name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->boolean('is_active'),
                'description' => $request->description,
            ]);
            
            DB::commit();
            
            return redirect()->route('academic-periods.index')
                           ->with('success', 'Academic period updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                        ->with('error', 'Failed to update academic period: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AcademicPeriod $academicPeriod)
    {
        try {
            DB::beginTransaction();
            
            // Check if period has attendance records
            if ($academicPeriod->attendances()->count() > 0) {
                return back()->with('error', 'Cannot delete academic period that has attendance records.');
            }
            
            // Check if it's the current period
            if ($academicPeriod->is_current) {
                return back()->with('error', 'Cannot delete the current academic period.');
            }
            
            $academicPeriod->delete();
            
            DB::commit();
            
            return redirect()->route('academic-periods.index')
                           ->with('success', 'Academic period deleted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to delete academic period: ' . $e->getMessage());
        }
    }

    /**
     * Set the specified period as current
     */
    public function setCurrent(AcademicPeriod $academicPeriod)
    {
        try {
            DB::beginTransaction();
            
            // Remove current status from all periods
            AcademicPeriod::where('is_current', true)->update(['is_current' => false]);
            
            // Set this period as current
            $academicPeriod->update(['is_current' => true, 'is_active' => true]);
            
            DB::commit();
            
            return back()->with('success', 'Academic period set as current successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to set current period: ' . $e->getMessage());
        }
    }

    /**
     * Create next academic period
     */
    public function createNext(AcademicPeriod $academicPeriod)
    {
        try {
            DB::beginTransaction();
            
            $nextPeriod = $academicPeriod->createNextPeriod();
            
            DB::commit();
            
            return redirect()->route('academic-periods.show', $nextPeriod)
                           ->with('success', 'Next academic period created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to create next period: ' . $e->getMessage());
        }
    }
}
