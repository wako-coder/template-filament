<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // For 10,000,000 records, we need to use chunked inserts for performance
        $this->insertStudentsChunked(10_000_000);
    }

    private function insertStudentsChunked(int $totalRecords): void
    {

        $faker = Faker::create();
        $chunkSize = 1000; // Adjust based on memory capacity
        $firstNameList = ['James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth', 'David', 'Barbara', 'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen', 'Christopher', 'Nancy', 'Daniel', 'Lisa', 'Matthew', 'Betty', 'Anthony', 'Helen', 'Mark', 'Sandra', 'Donald', 'Donna', 'Steven', 'Carol', 'Paul', 'Ruth', 'Andrew', 'Sharon', 'Joshua', 'Michelle', 'Kenneth', 'Laura', 'Kevin', 'Sarah', 'Brian', 'Kimberly', 'George', 'Deborah', 'Edward', 'Dorothy', 'Ronald', 'Lisa', 'Timothy', 'Nancy', 'Jason', 'Karen', 'Jeffrey', 'Betty', 'Ryan', 'Helen', 'Jacob', 'Sandra', 'Gary', 'Donna', 'Nicholas', 'Carol', 'Eric', 'Ruth', 'Jonathan', 'Sharon', 'Stephen', 'Michelle', 'Larry', 'Laura', 'Justin', 'Sarah', 'Scott', 'Kimberly', 'Brandon', 'Deborah', 'Benjamin', 'Dorothy', 'Samuel', 'Lisa', 'Gregory', 'Nancy', 'Alexander', 'Karen', 'Patrick', 'Betty', 'Frank', 'Helen', 'Raymond', 'Sandra', 'Jack', 'Donna', 'Dennis', 'Carol', 'Jerry', 'Ruth', 'Tyler', 'Sharon', 'Aaron', 'Michelle', 'Jose', 'Laura', 'Adam', 'Sarah', 'Nathan', 'Kimberly', 'Henry', 'Deborah', 'Douglas', 'Dorothy', 'Zachary', 'Lisa', 'Peter', 'Nancy', 'Kyle', 'Karen', 'Ethan', 'Betty', 'Walter', 'Helen', 'Noah', 'Sandra', 'Jeremy', 'Donna', 'Christian', 'Carol', 'Keith', 'Ruth', 'Roger', 'Sharon', 'Terry', 'Michelle', 'Gerald', 'Laura', 'Harold', 'Sarah', 'Sean', 'Kimberly', 'Austin', 'Deborah', 'Carl', 'Dorothy', 'Arthur', 'Lisa', 'Lawrence', 'Nancy', 'Dylan', 'Karen', 'Jesse', 'Betty', 'Jordan', 'Helen', 'Bryan', 'Sandra', 'Billy', 'Donna', 'Bruce', 'Carol', 'Gabriel', 'Ruth', 'Joe', 'Sharon', 'Logan', 'Michelle'];
        
        $lastNameList = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores', 'Green', 'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell', 'Carter', 'Roberts', 'Gomez', 'Phillips', 'Evans', 'Turner', 'Diaz', 'Parker', 'Cruz', 'Edwards', 'Collins', 'Reyes', 'Stewart', 'Morris', 'Morales', 'Murphy', 'Cook', 'Rogers', 'Gutierrez', 'Ortiz', 'Morgan', 'Cooper', 'Peterson', 'Bailey', 'Reed', 'Kelly', 'Howard', 'Ramos', 'Kim', 'Cox', 'Ward', 'Richardson', 'Watson', 'Brooks', 'Chavez', 'Wood', 'James', 'Bennett', 'Gray', 'Mendoza', 'Ruiz', 'Hughes', 'Price', 'Alvarez', 'Castillo', 'Sanders', 'Patel', 'Myers', 'Long', 'Ross', 'Foster', 'Jimenez', 'Powell', 'Jenkins', 'Perry', 'Russell', 'Sullivan', 'Bell', 'Coleman', 'Butler', 'Henderson', 'Barnes', 'Gonzales', 'Fisher'];
        
        $countries = ['US', 'CA', 'UK', 'AU', 'DE', 'FR', 'IN', 'Other'];
        $genders = ['male', 'female', 'other'];
        $statuses = ['active', 'inactive', 'suspended'];

        $totalChunks = ceil($totalRecords / $chunkSize);
        
        for ($chunkIndex = 0; $chunkIndex < $totalChunks; $chunkIndex++) {
            $students = [];
            $startId = $chunkIndex * $chunkSize + 1;
            $endId = min(($chunkIndex + 1) * $chunkSize, $totalRecords);

            for ($i = $startId; $i <= $endId; $i++) {
                $firstName = $firstNameList[array_rand($firstNameList)];
                $lastName = $lastNameList[array_rand($lastNameList)];
                
                $students[] = [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => strtolower($firstName . '.' . $lastName . $i . '@example.com'),
                    'phone' => '+1-' . rand(100, 999) . '-' . rand(100, 999) . '-' . rand(1000, 9999),
                    'date_of_birth' => Carbon::now()->subYears(rand(15, 60))->format('Y-m-d'),
// ...
                    'address' => fake()->streetAddress,
                    'city' => fake()->city,
                    'state' => fake()->state,
                    'zip_code' => fake()->postcode,
                    'country' => $countries[array_rand($countries)],
                    'status' => $statuses[array_rand($statuses)],
 'enrollment_date' => Carbon::now()->subYears(rand(0, 10))->format('Y-m-d'),
                    'student_id' => 'STU' . str_pad($i, 8, '0', STR_PAD_LEFT), // Generate unique ID
                    'notes' => fake()->optional()->sentence(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('students')->insert($students);
            
            $this->command->info("Inserted chunk " . ($chunkIndex + 1) . " of $totalChunks");
        }
    }
}
