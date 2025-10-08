<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index(Request $request)
    {
        $query = Student::query();
        
        // Filter by department if provided
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        }
        
        // Filter by year if provided
        if ($request->has('year') && $request->year) {
            $query->where('year', $request->year);
        }
        
        // Search by name or roll number
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%");
            });
        }
        
        $students = $query->with('department')->orderBy('name')->paginate(15);
        
        // Get departments for filter dropdown
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        
        // Get unique years for filter dropdown
        $years = Student::select('year')->distinct()->pluck('year');
        
        return view('students.index', compact('students', 'departments', 'years'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        
        return view('students.create', compact('departments'));
    }
    
    /**
     * Get available years for a department.
     */
    public function getDepartmentYears($departmentId)
    {
        $department = \App\Models\Department::find($departmentId);
        
        if (!$department) {
            return response()->json(['years' => []]);
        }
        
        $years = range(1, $department->default_years);
        
        return response()->json(['years' => $years]);
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string|max:20|unique:students',
            'department_id' => 'required|exists:departments,id',
            'year' => ['required', Rule::in(['1', '2', '3', '4', '5'])],
            'joined_year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'current_semester' => 'required|integer|min:1|max:8',
            'email' => 'nullable|email|max:255|unique:students',
        ]);
        
        Student::create($validated);
        
        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        // Get attendance statistics for this student
        $stats = [
            'total' => $student->attendances()->count(),
            'present' => $student->attendances()->where('status', 'present')->count(),
            'absent' => $student->attendances()->where('status', 'absent')->count(),
        ];
        
        $stats['presentPercentage'] = $stats['total'] > 0 
            ? round(($stats['present'] / $stats['total']) * 100, 2) 
            : 0;
        
        // Get recent attendance records
        $recentAttendance = $student->attendances()
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();
        
        return view('students.show', compact('student', 'stats', 'recentAttendance'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        
        return view('students.edit', compact('student', 'departments'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students')->ignore($student->id),
            ],
            'department_id' => 'required|exists:departments,id',
            'year' => ['required', Rule::in(['1', '2', '3', '4', '5'])],
            'joined_year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'current_semester' => 'required|integer|min:1|max:8',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student->id),
            ],
        ]);
        
        $student->update($validated);
        
        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Download demo Excel template for bulk import
     */
    public function downloadDemoExcel()
    {
        $filePath = base_path('demo_student_data.xlsx');
        
        if (!file_exists($filePath)) {
            abort(404, 'Demo file not found');
        }
        
        return response()->download($filePath, 'student_import_template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Process bulk import of students from Excel file
     */
    public function bulkImport(Request $request)
    {
        // Ensure we always return JSON
        $request->headers->set('Accept', 'application/json');
        
        try {
            // Log the request for debugging
            \Log::info('Bulk import started', ['file_size' => $request->file('excel_file') ? $request->file('excel_file')->getSize() : 'no file']);
            
            $request->validate([
                'excel_file' => 'required|file|mimes:xlsx,xls|max:2048'
            ]);

            $file = $request->file('excel_file');
            
            // Import Excel data using a simpler approach
            $data = Excel::toArray([], $file);
            
            // Alternative: Use Excel::import with a collection
            // $collection = Excel::toCollection(new \Illuminate\Support\Collection, $file);
            // $data = $collection->toArray();

            if (empty($data) || empty($data[0])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Excel file is empty or invalid'
                ]);
            }

            $rows = $data[0];
            $header = array_shift($rows); // Remove header row
            
            $importedCount = 0;
            $errors = [];
            
            // Get all departments for validation
            $departments = Department::pluck('name', 'id')->toArray();
            $departmentNames = array_values($departments);
            
            DB::beginTransaction();
            
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2; // +2 because we removed header and arrays are 0-indexed
                
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }
                
                // Ensure we have at least 4 columns (name, roll_number, department, year)
                if (count($row) < 4) {
                    $errors[] = "Row {$rowNumber}: Insufficient data";
                    continue;
                }
                
                $studentData = [
                    'name' => trim($row[0] ?? ''),
                    'roll_number' => trim($row[1] ?? ''),
                    'department' => trim($row[2] ?? ''),
                    'year' => trim($row[3] ?? ''),
                    'email' => isset($row[4]) ? trim($row[4]) : null,
                ];
                
                // Validate required fields
                $validator = Validator::make($studentData, [
                    'name' => 'required|string|max:255',
                    'roll_number' => 'required|string|max:255|unique:students,roll_number',
                    'department' => ['required', 'string', Rule::in($departmentNames)],
                    'year' => ['required', Rule::in(['1', '2', '3', '4', '5'])],
                    'email' => 'nullable|email|max:255|unique:students,email',
                ]);
                
                if ($validator->fails()) {
                    $errors[] = "Row {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    continue;
                }
                
                // Find department ID
                $departmentId = array_search($studentData['department'], $departments);
                if (!$departmentId) {
                    $errors[] = "Row {$rowNumber}: Department '{$studentData['department']}' not found";
                    continue;
                }
                
                // Create student
                try {
                    Student::create([
                        'name' => $studentData['name'],
                        'roll_number' => $studentData['roll_number'],
                        'department' => $studentData['department'],
                        'department_id' => $departmentId,
                        'year' => $studentData['year'],
                        'email' => $studentData['email'],
                    ]);
                    
                    $importedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Row {$rowNumber}: Failed to create student - " . $e->getMessage();
                }
            }
            
            if (!empty($errors) && $importedCount === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed. Errors: ' . implode('; ', array_slice($errors, 0, 5))
                ]);
            }
            
            DB::commit();
            
            $message = "Successfully imported {$importedCount} students.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " rows had errors.";
            }
            
            return response()->json([
                'success' => true,
                'count' => $importedCount,
                'message' => $message,
                'errors' => $errors
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Bulk import validation failed', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_flatten($e->errors()))
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bulk import failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete methods moved to StudentDeleteController
}