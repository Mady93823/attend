<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin user for recording attendance
        $adminUser = \App\Models\User::firstOrCreate(
            ['email' => 'admin@attendance.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );

        $students = [
            // Computer Science Department
            [
                'name' => 'Arjun Kumar',
                'roll_number' => 'CS001',
                'department' => 'CS',
                'year' => 1,
            ],
            [
                'name' => 'Priya Sharma',
                'roll_number' => 'CS002',
                'department' => 'CS',
                'year' => 2,
            ],
            [
                'name' => 'Rahul Patel',
                'roll_number' => 'CS003',
                'department' => 'CS',
                'year' => 3,
            ],
            [
                'name' => 'Sneha Reddy',
                'roll_number' => 'CS004',
                'department' => 'CS',
                'year' => 1,
            ],
            
            // Tamil Department
            [
                'name' => 'Karthik Murugan',
                'roll_number' => 'TAM001',
                'department' => 'Tamil',
                'year' => 1,
            ],
            [
                'name' => 'Meera Krishnan',
                'roll_number' => 'TAM002',
                'department' => 'Tamil',
                'year' => 2,
            ],
            [
                'name' => 'Suresh Raman',
                'roll_number' => 'TAM003',
                'department' => 'Tamil',
                'year' => 3,
            ],
            
            // Biology Department
            [
                'name' => 'Ananya Singh',
                'roll_number' => 'BIO001',
                'department' => 'Biology',
                'year' => 1,
            ],
            [
                'name' => 'Vikram Joshi',
                'roll_number' => 'BIO002',
                'department' => 'Biology',
                'year' => 2,
            ],
            [
                'name' => 'Divya Nair',
                'roll_number' => 'BIO003',
                'department' => 'Biology',
                'year' => 3,
            ],
        ];

        foreach ($students as $studentData) {
            Student::updateOrCreate(
                ['roll_number' => $studentData['roll_number']],
                $studentData
            );
        }

        // Create some sample attendance data for the last 15 days
        $this->createSampleAttendanceData($adminUser);
    }

    /**
     * Create sample attendance data for testing analytics
     */
    private function createSampleAttendanceData($adminUser)
    {
        $students = Student::all();
        
        // Create attendance for the last 15 days
        for ($i = 14; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            
            foreach ($students as $student) {
                // Create different attendance patterns for testing
                $status = $this->getAttendanceStatus($student, $i);
                
                \App\Models\Attendance::create([
                    'student_id' => $student->id,
                    'date' => $date,
                    'status' => $status,
                    'recorded_by' => $adminUser->id,
                ]);
            }
        }
    }

    /**
     * Generate attendance status based on student patterns for testing
     */
    private function getAttendanceStatus($student, $daysAgo)
    {
        // Create different patterns for testing analytics
        switch ($student->roll_number) {
            case 'CS001': // Arjun - Very regular (95% attendance)
                return rand(1, 100) <= 95 ? 'present' : 'absent';
                
            case 'CS002': // Priya - Good attendance (85% attendance)
                return rand(1, 100) <= 85 ? 'present' : 'absent';
                
            case 'CS003': // Rahul - Poor attendance (60% attendance)
                return rand(1, 100) <= 60 ? 'present' : 'absent';
                
            case 'CS004': // Sneha - Long absentee (absent for last 5 days)
                return $daysAgo < 5 ? 'absent' : (rand(1, 100) <= 80 ? 'present' : 'absent');
                
            case 'TAM001': // Karthik - Frequent bunker with Meera
            case 'TAM002': // Meera - Frequent bunker with Karthik
                // They bunk together on specific days
                $bunkDays = [1, 3, 5, 8, 10, 12]; // Days they bunk together
                if (in_array($daysAgo, $bunkDays)) {
                    return 'absent';
                }
                return rand(1, 100) <= 75 ? 'present' : 'absent';
                
            case 'TAM003': // Suresh - Average attendance (70%)
                return rand(1, 100) <= 70 ? 'present' : 'absent';
                
            case 'BIO001': // Ananya - Excellent attendance (98%)
                return rand(1, 100) <= 98 ? 'present' : 'absent';
                
            case 'BIO002': // Vikram - Long absentee (absent for last 4 days)
                return $daysAgo < 4 ? 'absent' : (rand(1, 100) <= 85 ? 'present' : 'absent');
                
            case 'BIO003': // Divya - Regular attendance (80%)
                return rand(1, 100) <= 80 ? 'present' : 'absent';
                
            default:
                return rand(1, 100) <= 75 ? 'present' : 'absent';
        }
    }
}