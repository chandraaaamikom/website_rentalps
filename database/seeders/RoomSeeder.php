<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['room_name' => 'Kartel 1', 'type_id' => 1, 'status' => 'available'],
            ['room_name' => 'Kartel 2', 'type_id' => 2, 'status' => 'available'],
            ['room_name' => 'Kartel 3', 'type_id' => 3, 'status' => 'available'],
            ['room_name' => 'Kartel 4', 'type_id' => 1, 'status' => 'available'],
            ['room_name' => 'Kartel 5', 'type_id' => 2, 'status' => 'available'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}