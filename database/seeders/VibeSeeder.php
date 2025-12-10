<?php

namespace Database\Seeders;

use App\Models\Vibe;
use Illuminate\Database\Seeder;

class VibeSeeder extends Seeder
{
    public function run(): void
    {
        $vibes = [
            'Tenang',
            'Ramai',
            'Cozy',
            'Modern',
            'Vintage',
            'Minimalis',
            'Industrial',
            'Estetik',
            'Romantis',
            'Santai',
        ];

        foreach ($vibes as $vibe) {
            Vibe::create(['name' => $vibe]);
        }
    }
}
