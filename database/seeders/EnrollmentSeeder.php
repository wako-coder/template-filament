<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $courses = Course::all();

        // Add some enrollments with various progress levels
        foreach ($students as $student) {
            foreach ($courses as $course) {
                // Randomly decide if student is enrolled in this course
                if (rand(0, 1) === 1) {
                    Enrollment::create([
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                        'enrollment_date' => fake()->dateBetween('-2 years', 'now'),
                        'status' => 'in_progress',
                        'progress' => rand(0, 100), // Random progress from 0 to 100%
                    ]);
                }
            }
        }
    }
}