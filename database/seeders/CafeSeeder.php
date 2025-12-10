<?php

namespace Database\Seeders;

use App\Enums\CafePriceRange;
use App\Enums\GeneralStatus;
use App\Models\Cafe;
use App\Models\CafePhoto;
use App\Models\Facility;
use App\Models\Review;
use App\Models\User;
use App\Models\Vibe;
use Illuminate\Database\Seeder;

class CafeSeeder extends Seeder
{
    public function run(): void
    {
        $facilities = Facility::all();
        $vibes = Vibe::all();
        $member = User::where('email', 'zeynep.demir@cafexplore.com')->first();

        $cafes = [
            [
                'name' => 'Kopi Kenangan',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'description' => 'Kafe modern dengan suasana cozy dan WiFi cepat. Cocok untuk bekerja atau meeting.',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'price_range' => CafePriceRange::MODERATE,
                'phone' => '021-12345678',
                'website' => 'https://kopikenangan.com',
                'status' => GeneralStatus::APPROVED,
            ],
            [
                'name' => 'Starbucks Reserve',
                'address' => 'Plaza Indonesia, Jl. MH Thamrin, Jakarta',
                'description' => 'Premium coffee experience dengan interior mewah dan pelayanan terbaik.',
                'latitude' => -6.1944,
                'longitude' => 106.8229,
                'price_range' => CafePriceRange::EXPENSIVE,
                'phone' => '021-98765432',
                'website' => 'https://starbucks.co.id',
                'status' => GeneralStatus::APPROVED,
            ],
            [
                'name' => 'Warung Kopi Pak Haji',
                'address' => 'Jl. Raya Condet No. 45, Jakarta Timur',
                'description' => 'Kafe tradisional dengan harga terjangkau dan kopi nikmat.',
                'latitude' => -6.2615,
                'longitude' => 106.8714,
                'price_range' => CafePriceRange::CHEAP,
                'phone' => '081234567890',
                'status' => GeneralStatus::APPROVED,
            ],
        ];

        foreach ($cafes as $cafeData) {
            // Operating hours
            $operatingHours = [
                'monday' => [['open' => '08:00', 'close' => '22:00']],
                'tuesday' => [['open' => '08:00', 'close' => '22:00']],
                'wednesday' => [['open' => '08:00', 'close' => '22:00']],
                'thursday' => [['open' => '08:00', 'close' => '22:00']],
                'friday' => [['open' => '08:00', 'close' => '23:00']],
                'saturday' => [['open' => '09:00', 'close' => '23:00']],
                'sunday' => [['open' => '09:00', 'close' => '22:00']],
            ];

            $cafeData['operating_hours'] = $operatingHours;

            $cafe = Cafe::create($cafeData);

            // Attach random facilities
            $cafe->facilities()->attach(
                $facilities->random(rand(3, 6))->pluck('id')->toArray()
            );

            // Attach random vibes
            $cafe->vibes()->attach(
                $vibes->random(rand(2, 4))->pluck('id')->toArray()
            );

            $photos = [
                'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800',
                'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800',
                'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800',
                'https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=800',
        ];

            foreach ($photos as $index => $url) {
                CafePhoto::create([
                    'cafe_id' => $cafe->id,
                    'url' => $url,
                    'caption' => ($index === 0 ? 'Interior ' : 'Area ') . $cafe->name,
                    'is_primary' => $index === 0,
                    'uploaded_by_user_id' => $member->id,
                ]);
            }
            // Create reviews
            for ($i = 0; $i < rand(3, 8); $i++) {
                Review::create([
                    'cafe_id' => $cafe->id,
                    'user_id' => $member->id,
                    'rating' => rand(3, 5),
                    'content' => 'Kafe yang bagus dengan pelayanan memuaskan. Highly recommended!',
                    'status' => GeneralStatus::APPROVED,
                ]);
            }
        }
    }
}