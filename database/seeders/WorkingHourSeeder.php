<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkingHour;
use Carbon\Carbon;

class WorkingHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first user or create one if none exists
        $user = \App\Models\User::first();
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => 'Default Admin',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
            ]);
        }
        $userId = $user->id;
        
        // Generate working hours for the past month
        $startDate = Carbon::now()->subDays(30);
        
        for ($i = 0; $i < 30; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            // Skip weekends randomly to simulate realistic schedule
            if (rand(1, 7) > 2) { // ~70% chance to have working hours on any day
                $startTime = $date->copy()->setTime(rand(7, 10), rand(0, 59));
                $endTime = $date->copy()->setTime(rand(15, 19), rand(0, 59));
                
                $breakDuration = rand(0, 2); // 0-2 hours break
                $totalHours = $endTime->diffInHours($startTime) - $breakDuration;
                
                WorkingHour::create([
                    'user_id' => $userId,
                    'date' => $date,
                    'start_time' => $startTime->format('H:i:s'),
                    'end_time' => $endTime->format('H:i:s'),
                    'break_duration' => $breakDuration,
                    'total_hours' => max(0, $totalHours),
                    'activity_level' => rand(30, 100), // Random activity level
                    'notes' => rand(0, 3) === 0 ? 'Special project day' : null
                ]);
            }
        }
    }
}