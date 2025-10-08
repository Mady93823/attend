<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments with their student counts.
     */
    public function index()
    {
        // Get all active departments with their students
        $departments = Department::active()
            ->with('students')
            ->orderBy('name')
            ->get();

        $years = range(1, 5); // Years 1-5

        return view('departments.index', compact('departments', 'years'));
    }

    /**
     * Store a new department.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'default_years' => 'required|integer|min:1|max:5',
            'description' => 'nullable|string|max:500',
        ]);

        Department::create([
            'name' => $request->name,
            'default_years' => $request->default_years,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'default_years' => 'required|integer|min:1|max:5',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $department->update([
            'name' => $request->name,
            'default_years' => $request->default_years,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        $studentCount = $department->students()->count();

        if ($studentCount > 0) {
            return redirect()->route('departments.index')
                ->with('error', 'Cannot delete department. It has ' . $studentCount . ' students.');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    /**
     * Bulk delete departments.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'department_ids' => 'required|array|min:1',
            'department_ids.*' => 'exists:departments,id'
        ]);

        $departmentIds = $request->department_ids;
        $departments = Department::whereIn('id', $departmentIds)->get();
        
        // Check if any departments have students
        $departmentsWithStudents = [];
        foreach ($departments as $department) {
            $studentCount = $department->students()->count();
            if ($studentCount > 0) {
                $departmentsWithStudents[] = $department->name . ' (' . $studentCount . ' students)';
            }
        }

        if (!empty($departmentsWithStudents)) {
            return redirect()->route('departments.index')
                ->with('error', 'Cannot delete the following departments as they have students: ' . implode(', ', $departmentsWithStudents));
        }

        // Delete departments that have no students
        Department::whereIn('id', $departmentIds)->delete();
        
        $deletedCount = count($departmentIds);
        return redirect()->route('departments.index')
            ->with('success', $deletedCount . ' department(s) deleted successfully.');
    }
}
