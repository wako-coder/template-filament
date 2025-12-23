<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       User::factory()->create([
    'name' => 'Site Administrator',
    'email' => 'admin@admin.com',
    // 'is_admin' => true, 
    // Add the password field, encrypted using Hash::make()
    'password' => Hash::make('12345678'), // <-- Set your desired password here
]);
    }
}
