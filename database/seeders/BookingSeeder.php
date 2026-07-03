<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bookings = [
            // Summer Music Festival bookings
            ['event_id' => 1, 'customer_name' => 'John Smith', 'customer_email' => 'john.smith@email.com', 'ticket_quantity' => 4, 'status' => 'confirmed'],
            ['event_id' => 1, 'customer_name' => 'Sarah Johnson', 'customer_email' => 'sarah.j@email.com', 'ticket_quantity' => 2, 'status' => 'confirmed'],
            ['event_id' => 1, 'customer_name' => 'Mike Davis', 'customer_email' => 'mike.d@email.com', 'ticket_quantity' => 6, 'status' => 'pending'],

            // Tech Innovation Conference bookings
            ['event_id' => 2, 'customer_name' => 'Emily Chen', 'customer_email' => 'emily.chen@email.com', 'ticket_quantity' => 1, 'status' => 'confirmed'],
            ['event_id' => 2, 'customer_name' => 'David Wilson', 'customer_email' => 'david.w@email.com', 'ticket_quantity' => 3, 'status' => 'pending'],
            ['event_id' => 2, 'customer_name' => 'Lisa Anderson', 'customer_email' => 'lisa.a@email.com', 'ticket_quantity' => 2, 'status' => 'cancelled'],

            // Art & Design Expo bookings
            ['event_id' => 3, 'customer_name' => 'Robert Brown', 'customer_email' => 'robert.b@email.com', 'ticket_quantity' => 2, 'status' => 'confirmed'],
            ['event_id' => 3, 'customer_name' => 'Jennifer Lee', 'customer_email' => 'jen.lee@email.com', 'ticket_quantity' => 5, 'status' => 'pending'],

            // Food & Wine Tasting Night bookings
            ['event_id' => 4, 'customer_name' => 'Chris Martinez', 'customer_email' => 'chris.m@email.com', 'ticket_quantity' => 2, 'status' => 'confirmed'],
            ['event_id' => 4, 'customer_name' => 'Amanda Taylor', 'customer_email' => 'amanda.t@email.com', 'ticket_quantity' => 4, 'status' => 'confirmed'],
            ['event_id' => 4, 'customer_name' => 'Kevin White', 'customer_email' => 'kevin.w@email.com', 'ticket_quantity' => 1, 'status' => 'cancelled'],

            // Startup Pitch Competition bookings
            ['event_id' => 5, 'customer_name' => 'Jessica Garcia', 'customer_email' => 'jessica.g@email.com', 'ticket_quantity' => 2, 'status' => 'confirmed'],
            ['event_id' => 5, 'customer_name' => 'Daniel Moore', 'customer_email' => 'daniel.m@email.com', 'ticket_quantity' => 1, 'status' => 'pending'],

            // Community Charity Run bookings
            ['event_id' => 6, 'customer_name' => 'Rachel Kim', 'customer_email' => 'rachel.k@email.com', 'ticket_quantity' => 10, 'status' => 'confirmed'],
            ['event_id' => 6, 'customer_name' => 'Tom Harris', 'customer_email' => 'tom.h@email.com', 'ticket_quantity' => 5, 'status' => 'pending'],
        ];

        foreach ($bookings as $bookingData) {
            Booking::create($bookingData);

            // Decrement available tickets for non-cancelled bookings
            if ($bookingData['status'] !== 'cancelled') {
                Event::where('id', $bookingData['event_id'])
                    ->decrement('available_tickets', $bookingData['ticket_quantity']);
            }
        }
    }
}
