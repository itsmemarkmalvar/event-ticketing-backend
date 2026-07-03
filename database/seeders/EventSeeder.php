<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Summer Music Festival 2026',
                'date' => '2026-08-15',
                'total_capacity' => 500,
                'available_tickets' => 500,
            ],
            [
                'title' => 'Tech Innovation Conference',
                'date' => '2026-09-20',
                'total_capacity' => 200,
                'available_tickets' => 200,
            ],
            [
                'title' => 'Art & Design Expo',
                'date' => '2026-07-25',
                'total_capacity' => 150,
                'available_tickets' => 150,
            ],
            [
                'title' => 'Food & Wine Tasting Night',
                'date' => '2026-08-05',
                'total_capacity' => 80,
                'available_tickets' => 80,
            ],
            [
                'title' => 'Startup Pitch Competition',
                'date' => '2026-10-10',
                'total_capacity' => 300,
                'available_tickets' => 300,
            ],
            [
                'title' => 'Community Charity Run',
                'date' => '2026-11-01',
                'total_capacity' => 1000,
                'available_tickets' => 1000,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
