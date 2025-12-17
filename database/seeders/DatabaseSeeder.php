<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::create([
            'name' => 'kale',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456'),
            'role' => UserRole::ADMIN,
            'bio' => 'Administrator sistem Cafexplore',
        ]);

        User::create([
            'name' => 'zi',
            'email' => 'zi@gmail.com',
            'password' => bcrypt('password'),
            'role' => UserRole::MEMBER,
            'bio' => 'Member Cafexplore and No.1 Supporter',
        ]);

        $this->call([
            FacilitySeeder::class,
            VibeSeeder::class,
            CafeSeeder::class,
        ]);
    }
}
