<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class StudentDeleteController extends Controller
{
    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        try {
            // Log the delete attempt
            Log::info('Individual student delete attempt', [
                'student_id' => $student->id,
                'student_name' => $student->name,
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name
            ]);

            // Note: Attendance records will be preserved even after student deletion

            // Perform the deletion
            $student->delete();
            
            Log::info('Student deleted successfully', [
                'student_id' => $student->id,
                'student_name' => $student->name
            ]);
            
            return redirect()->route('students.index')
                ->with('success', 'Student deleted successfully.');
                
        } catch (\Exception $e) {
            Log::error('Error deleting student', [
                'student_id' => $student->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('students.index')
                ->with('error', 'An error occurred while deleting the student.');
        }
    }

    /**
     * Remove multiple students from storage.
     */
    public function bulkDelete(Request $request)
    {
        try {
            // Log the bulk delete attempt
            Log::info('Bulk delete attempt', [
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name,
                'request_data' => $request->all()
            ]);

            $request->validate([
                'student_ids' => 'required|json',
            ]);

            $studentIds = json_decode($request->student_ids, true);
            
            if (empty($studentIds)) {
                Log::warning('Bulk delete failed - no students selected');
                return redirect()->route('students.index')
                    ->with('error', 'No students selected for deletion.');
            }

            Log::info('Processing bulk delete', [
                'student_ids' => $studentIds,
                'count' => count($studentIds)
            ]);

            // Note: Attendance records will be preserved even after student deletion

            // Perform the bulk deletion
            $deletedCount = Student::whereIn('id', $studentIds)->delete();
            
            Log::info('Bulk delete completed successfully', [
                'deleted_count' => $deletedCount,
                'student_ids' => $studentIds
            ]);
            
            return redirect()->route('students.index')
                ->with('success', "{$deletedCount} student(s) deleted successfully.");
                
        } catch (\Exception $e) {
            Log::error('Error in bulk delete', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->route('students.index')
                ->with('error', 'An error occurred during bulk deletion.');
        }
    }
}