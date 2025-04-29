<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buildings = config('rooms.buildings');
        $floors = config('rooms.floor_count');
        $roomsPerFloor = config('rooms.room_count_in_floor');

        foreach ($buildings as $building) {
            for ($floor = 1; $floor <= $floors; $floor++) {
                for ($room = 1; $room <= $roomsPerFloor; $room++) {
                    $roomNumber = str_pad($room, 2, '0', STR_PAD_LEFT);
                    $roomName = $building . $floor . $roomNumber;
                    Room::firstOrCreate(['name' => $roomName]);
                }
            }
        }
    }
}
