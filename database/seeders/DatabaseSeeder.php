<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin Cafexplore',
            'email' => 'admin@cafexplore.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ADMIN,
            'bio' => 'Administrator sistem Cafexplore',
        ]);

        // Member user
        User::create([
            'name' => 'Zeynep Demir',
            'email' => 'zeynep.demir@cafexplore.com',
            'password' => bcrypt('password'),
            'role' => UserRole::MEMBER,
            'bio' => 'Penikmat kopi sejati',
        ]);

        $this->call([
            FacilitySeeder::class,
            VibeSeeder::class,
            CafeSeeder::class,
        ]);
    }
}
