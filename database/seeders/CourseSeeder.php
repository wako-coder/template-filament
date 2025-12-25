<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::create([
            'name' => 'Basic English',
            'description' => 'Learn basic English language skills',
            'code' => 'ENG101',
            'credits' => 3,
            'status' => 'active'
        ]);

        Course::create([
            'name' => 'Grammar and Punctuation',
            'description' => 'Advanced grammar and punctuation rules',
            'code' => 'ENG201',
            'credits' => 3,
            'status' => 'active'
        ]);

        Course::create([
            'name' => 'Practice Speaking English',
            'description' => 'Oral communication and pronunciation',
            'code' => 'ENG102',
            'credits' => 2,
            'status' => 'active'
        ]);

        Course::create([
            'name' => 'Digital Marketing Basics',
            'description' => 'Introduction to digital marketing strategies',
            'code' => 'MKT101',
            'credits' => 3,
            'status' => 'active'
        ]);
    }
}
