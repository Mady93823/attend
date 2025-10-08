<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;

echo "=== Debugging Attendance for 2025-09-12 ===\n\n";

// Check if any attendance records exist for 2025-09-12
$attendanceRecords = Attendance::where('date', '2025-09-12')->get();
echo "Total attendance records for 2025-09-12: " . $attendanceRecords->count() . "\n";

if ($attendanceRecords->count() > 0) {
    echo "\nAttendance records found:\n";
    foreach ($attendanceRecords as $record) {
        $student = Student::find($record->student_id);
        echo "- Student: {$student->name} ({$student->roll_number}) - Status: {$record->status}\n";
    }
} else {
    echo "No attendance records found for 2025-09-12\n";
}

// Check the date range that homepage uses
echo "\n=== Homepage Date Range ===\n";
$dates = collect();
for ($i = 0; $i <= 9; $i++) {
    $dates->push(Carbon::today()->subDays($i)->toDateString());
}

echo "Homepage shows dates: " . $dates->implode(', ') . "\n";
echo "Does 2025-09-12 fall in this range? " . ($dates->contains('2025-09-12') ? 'YES' : 'NO') . "\n";

echo "\nToday's date: " . Carbon::today()->toDateString() . "\n";
echo "2025-09-12 is " . Carbon::parse('2025-09-12')->diffInDays(Carbon::today()) . " days ago\n";