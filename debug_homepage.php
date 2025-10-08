<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;

// Get the last 10 days (same logic as homepage)
$dates = collect();
for ($i = 9; $i >= 0; $i--) {
    $dates->push(Carbon::now()->subDays($i)->format('Y-m-d'));
}

echo "Debug: Homepage Data Retrieval\n";
echo "==============================\n";
echo "Dates being checked: " . $dates->implode(', ') . "\n\n";

// Get students with attendance (same query as homepage)
$students = Student::with(['attendances' => function($query) use ($dates) {
    $query->whereIn('date', $dates);
}])->orderBy('name')->get();

echo "Total students found: " . $students->count() . "\n\n";

// Check specific student (MadyKhan) and 2025-09-12
$targetDate = '2025-09-12';
$targetStudent = $students->where('name', 'MadyKhan')->first();

if ($targetStudent) {
    echo "Student: {$targetStudent->name}\n";
    echo "Student ID: {$targetStudent->id}\n";
    echo "Loaded attendances count: " . $targetStudent->attendances->count() . "\n";
    
    echo "\nAttendances loaded for this student:\n";
    foreach ($targetStudent->attendances as $att) {
        echo "- Date: {$att->date}, Status: {$att->status}\n";
    }
    
    echo "\nChecking specific date: {$targetDate}\n";
    $attendance = $targetStudent->attendances->filter(function($att) use ($targetDate) {
        return \Carbon\Carbon::parse($att->date)->format('Y-m-d') === $targetDate;
    })->first();
    
    if ($attendance) {
        echo "✓ Attendance found: Status = {$attendance->status}\n";
    } else {
        echo "✗ No attendance found in loaded collection\n";
        
        // Check if it exists in database directly
        $directCheck = Attendance::where('student_id', $targetStudent->id)
                                ->where('date', $targetDate)
                                ->first();
        
        if ($directCheck) {
            echo "✓ But exists in database: Status = {$directCheck->status}\n";
            echo "Issue: Attendance not loaded by the with() query\n";
        } else {
            echo "✗ Does not exist in database either\n";
        }
    }
    
    // Check if date is in the dates array
    if ($dates->contains($targetDate)) {
        echo "✓ Target date is in the dates array\n";
    } else {
        echo "✗ Target date is NOT in the dates array\n";
    }
} else {
    echo "Student 'MadyKhan' not found\n";
}

echo "\n==============================\n";
echo "Debug complete\n";