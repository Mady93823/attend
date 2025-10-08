<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DepartmentMigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all unique departments from existing students
        $existingDepartments = Student::select('department')
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department')
            ->filter()
            ->toArray();

        // Create departments with default 3 years
        foreach ($existingDepartments as $departmentName) {
            if (empty($departmentName) || $departmentName === 'Temporary Student') {
                continue;
            }

            $department = Department::firstOrCreate(
                ['name' => $departmentName],
                [
                    'default_years' => 3,
                    'is_active' => true,
                    'description' => 'Migrated from existing student data'
                ]
            );

            // Update students to use department_id
            Student::where('department', $departmentName)
                ->whereNull('department_id')
                ->update(['department_id' => $department->id]);
        }

        // Clean up any temporary students created during testing
        Student::where('name', 'Temporary Student')
            ->orWhere('roll_number', 'like', 'TEMP_%')
            ->delete();

        $this->command->info('Department migration completed successfully!');
        $this->command->info('Created ' . Department::count() . ' departments');
        $this->command->info('Updated ' . Student::whereNotNull('department_id')->count() . ' student records');
    }
}
