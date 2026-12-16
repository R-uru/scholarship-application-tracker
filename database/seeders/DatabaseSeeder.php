<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@scholarshiptracker.test'],
            [
                'name' => 'Admin User',
                'password' => 'password123',
            ]
        );

        $this->call([
            ScholarshipApplicationSeeder::class,
        ]);
    }
}
