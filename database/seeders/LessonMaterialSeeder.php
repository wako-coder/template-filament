<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LessonMaterial;
use App\Models\Course;

class LessonMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();
        
        foreach($courses as $course) {
            $materials = [
                [
                    'name' => $course->name . ' - Document',
                    'description' => 'Document file for ' . $course->name,
                    'file_name' => strtolower(str_replace(' ', '_', $course->name)) . '.pdf',
                    'file_path' => '/uploads/' . strtolower(str_replace(' ', '_', $course->name)) . '.pdf',
                    'file_size' => rand(1000000, 50000000), // 1MB to 50MB
                    'mime_type' => 'application/pdf',
                    'permission' => 'view',
                    'assignees_count' => rand(10, 100),
                ],
                [
                    'name' => $course->name . ' - Exercise',
                    'description' => 'Exercise file for ' . $course->name,
                    'file_name' => strtolower(str_replace(' ', '_', $course->name)) . '_exercise.docx',
                    'file_path' => '/uploads/' . strtolower(str_replace(' ', '_', $course->name)) . '_exercise.docx',
                    'file_size' => rand(1000000, 10000000), // 1MB to 10MB
                    'mime_type' => 'application/msword',
                    'permission' => 'edit',
                    'assignees_count' => rand(5, 50),
                ],
                [
                    'name' => $course->name . ' - Resource',
                    'description' => 'Additional resource for ' . $course->name,
                    'file_name' => strtolower(str_replace(' ', '_', $course->name)) . '_resource.mp3',
                    'file_path' => '/uploads/' . strtolower(str_replace(' ', '_', $course->name)) . '_resource.mp3',
                    'file_size' => rand(10000000, 100000000), // 10MB to 100MB
                    'mime_type' => 'audio/mpeg',
                    'permission' => 'view',
                    'assignees_count' => rand(20, 80),
                ],
            ];

            foreach ($materials as $material) {
                LessonMaterial::create([
                    'name' => $material['name'],
                    'description' => $material['description'],
                    'file_name' => $material['file_name'],
                    'file_path' => $material['file_path'],
                    'file_size' => $material['file_size'],
                    'mime_type' => $material['mime_type'],
                    'permission' => $material['permission'],
                    'course_id' => $course->id,
                    'assignees_count' => $material['assignees_count'],
                    'status' => 'active'
                ]);
            }
        }
    }
}
