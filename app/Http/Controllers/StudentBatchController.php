<?php

namespace App\Http\Controllers;

use App\Models\StudentBatch;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentBatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StudentBatch::with(['students.department']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Filter by academic year
        if ($request->has('academic_year') && $request->academic_year !== '') {
            $query->where('academic_year', $request->academic_year);
        }
        
        // Search by batch name
        if ($request->has('search') && $request->search) {
            $query->where('batch_name', 'like', '%' . $request->search . '%');
        }
        
        $batches = $query->orderBy('academic_year', 'desc')
                        ->orderBy('batch_name')
                        ->paginate(15);
        
        // Get unique academic years for filter
        $academicYears = StudentBatch::select('academic_year')
                                   ->distinct()
                                   ->orderBy('academic_year', 'desc')
                                   ->pluck('academic_year');
        
        return view('batches.index', compact('batches', 'academicYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::active()->orderBy('name')->get();
        return view('batches.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'batch_name' => 'required|string|max:255|unique:student_batches',
            'academic_year' => 'required|integer|min:2020|max:' . (date('Y') + 10),
            'admission_year' => 'required|integer|min:2020|max:' . date('Y'),
            'expected_graduation_year' => 'required|integer|min:' . (date('Y') + 1) . '|max:' . (date('Y') + 10),
            'department_id' => 'nullable|exists:departments,id',
            'total_semesters' => 'required|integer|min:1|max:12',
            'status' => 'required|in:active,inactive,graduated',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();
            
            $batch = StudentBatch::create($request->all());
            
            DB::commit();
            
            return redirect()->route('batches.index')
                           ->with('success', 'Student batch created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                        ->with('error', 'Failed to create batch: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentBatch $batch)
    {
        $batch->load(['students.department', 'students.attendances']);
        
        // Calculate batch statistics
        $totalStudents = $batch->students->count();
        $activeStudents = $batch->students->where('status', 'active')->count();
        
        // Get attendance statistics for current semester
        $attendanceStats = [];
        if ($totalStudents > 0) {
            $currentSemester = \App\Models\Setting::getCurrentSemester();
            $currentYear = \App\Models\Setting::getCurrentYear();
            
            foreach ($batch->students as $student) {
                $attendances = $student->attendances()
                                     ->currentSemester()
                                     ->get();
                
                $totalDays = $attendances->count();
                $presentDays = $attendances->where('status', 'present')->count();
                $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
                
                $attendanceStats[] = [
                    'student' => $student,
                    'total_days' => $totalDays,
                    'present_days' => $presentDays,
                    'percentage' => $percentage
                ];
            }
        }
        
        return view('batches.show', compact('batch', 'totalStudents', 'activeStudents', 'attendanceStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentBatch $batch)
    {
        $departments = Department::active()->orderBy('name')->get();
        return view('batches.edit', compact('batch', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentBatch $batch)
    {
        $request->validate([
            'batch_name' => 'required|string|max:255|unique:student_batches,batch_name,' . $batch->id,
            'academic_year' => 'required|integer|min:2020|max:' . (date('Y') + 10),
            'admission_year' => 'required|integer|min:2020|max:' . date('Y'),
            'expected_graduation_year' => 'required|integer|min:' . (date('Y') + 1) . '|max:' . (date('Y') + 10),
            'department_id' => 'nullable|exists:departments,id',
            'total_semesters' => 'required|integer|min:1|max:12',
            'status' => 'required|in:active,inactive,graduated',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();
            
            $batch->update($request->all());
            
            DB::commit();
            
            return redirect()->route('batches.index')
                           ->with('success', 'Student batch updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                        ->with('error', 'Failed to update batch: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentBatch $batch)
    {
        try {
            DB::beginTransaction();
            
            // Check if batch has students
            if ($batch->students()->count() > 0) {
                return back()->with('error', 'Cannot delete batch that has students assigned to it.');
            }
            
            $batch->delete();
            
            DB::commit();
            
            return redirect()->route('batches.index')
                           ->with('success', 'Student batch deleted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to delete batch: ' . $e->getMessage());
        }
    }

    /**
     * Promote batch to next semester
     */
    public function promote(StudentBatch $batch)
    {
        try {
            DB::beginTransaction();
            
            $currentSemester = $batch->getCurrentSemester();
            $nextSemester = $currentSemester + 1;
            
            if ($nextSemester > $batch->total_semesters) {
                // Graduate the batch
                $batch->update(['status' => 'graduated']);
                $message = 'Batch has been graduated successfully.';
            } else {
                // Update academic year if needed (assuming 2 semesters per year)
                if ($nextSemester % 2 === 1 && $nextSemester > 1) {
                    $batch->increment('academic_year');
                }
                $message = 'Batch promoted to semester ' . $nextSemester . ' successfully.';
            }
            
            DB::commit();
            
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to promote batch: ' . $e->getMessage());
        }
    }
}
