<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Carbon\Carbon; // This is correctly included, but not needed for the fix

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 💡 Recommendation: Use a defined, manageable chunk size even for smaller runs
        $this->insertStudentsChunked(200, 50); // Insert 200 students, chunked by 50
    }

    // Adjusted to take total records and chunk size as parameters
    private function insertStudentsChunked(int $totalRecords, int $chunkSize): void
    {
        // Use a local Faker instance for better control and performance
        $faker = Faker::create();

        $existingCount = DB::table('students')->count();
        $totalChunks = ceil($totalRecords / $chunkSize);
        
        $currentRecordCount = 0;

        for ($chunkIndex = 0; $chunkIndex < $totalChunks; $chunkIndex++) {
            $students = [];
            $startId = $existingCount + ($chunkIndex * $chunkSize) + 1;
            $endId = min($existingCount + (($chunkIndex + 1) * $chunkSize), $existingCount + $totalRecords);

            for ($i = $startId; $i <= $endId; $i++) {
                // Ensure correct Faker methods are used (e.g., dateBetween is capitalised if you switch to that)
                $students[] = [
                    'first_name' => $faker->firstName(),
                    'last_name' => $faker->lastName(),
                    'email' => $faker->unique()->safeEmail(),
                    'phone' => $faker->phoneNumber(),
                    // Using fake()->date() is fine, but if you need a range you can use dateBetween
                    'date_of_birth' => $faker->date('Y-m-d', '-15 years'), // Adjusted max age to 15 for realism
                    'gender' => $faker->randomElement(['male', 'female', 'other']),
                    'address' => $faker->address(),
                    'city' => $faker->city(),
                    'state' => $faker->state(),
                    'zip_code' => $faker->postcode(),
                    'country' => $faker->randomElement(['US', 'CA', 'UK', 'AU', 'DE', 'FR', 'IN', 'Other']),
                    'status' => $faker->randomElement(['active', 'inactive', 'suspended']),
                    'enrollment_date' => $faker->date('Y-m-d', '-10 years'),
                    'student_id' => 'STU' . str_pad($i, 8, '0', STR_PAD_LEFT),
                    'notes' => $faker->optional()->realText(200),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $currentRecordCount++;
            }
            
            // 🛑 THE CRITICAL MISSING STEP: INSERT THE CHUNK
            if (!empty($students)) {
                DB::table('students')->insert($students);
                $this->command->info("Inserted chunk " . ($chunkIndex + 1) . " (Records: $currentRecordCount)");
            }
        }
    }
}