<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $rooms = [
            [
                'name' => 'General',
                'description' => 'Talk about anything and everything',
                'icon' => '🏠'
            ],
            [
                'name' => 'Football',
                'description' => 'Super Eagles, EPL, La Liga - all football talk',
                'icon' => '⚽'
            ],
            [
                'name' => 'Food',
                'description' => 'Jollof wars, recipes, and food talk',
                'icon' => '🍲'
            ],
            [
                'name' => 'Market',
                'description' => 'Buy and sell, business talk',
                'icon' => '💰'
            ],
            [
                'name' => 'Tech',
                'description' => 'Programming, phones, gadgets',
                'icon' => '💻'
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
        
        $this->command->info('✅ Rooms created successfully!');
    }
}
