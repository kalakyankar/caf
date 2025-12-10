<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['name' => 'WiFi', 'icon' => '📶'],
            ['name' => 'Colokan', 'icon' => '🔌'],
            ['name' => 'AC', 'icon' => '❄️'],
            ['name' => 'Parkir', 'icon' => '🅿️'],
            ['name' => 'Toilet', 'icon' => '🚻'],
            ['name' => 'Mushola', 'icon' => '🕌'],
            ['name' => 'Outdoor', 'icon' => '🌳'],
            ['name' => 'Smoking Area', 'icon' => '🚬'],
            ['name' => 'Pet Friendly', 'icon' => '🐕'],
            ['name' => 'Non-Halal', 'icon' => '🍖'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}