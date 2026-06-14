<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = [
            [
                'type_name' => 'Platinum',
                'price_per_hour' => 50000,
                'description' => 'PS5, TV 55", AC, Soundsystem Premium'
            ],
            [
                'type_name' => 'Gold',
                'price_per_hour' => 35000,
                'description' => 'PS4 Pro, TV 43", AC, Soundsystem'
            ],
            [
                'type_name' => 'Diamond',
                'price_per_hour' => 75000,
                'description' => 'PS5, TV 65", AC, Soundsystem Premium, Sofa VIP'
            ],
        ];

        foreach ($roomTypes as $type) {
            RoomType::create($type);
        }
    }
}