<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hotel.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create 15 Customer Users
        $customers = collect();
        $customers->push(User::create([
            'name' => 'Customer User',
            'email' => 'customer@hotel.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]));
        for ($i = 0; $i < 14; $i++) {
            $customers->push(User::create([
                'name' => $faker->name,
                'email' => "customer{$i}@example.com",
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]));
        }

        // Create 20 Rooms
        $rooms = collect();
        $roomNames = [
            'Standard', 'Deluxe', 'Executive', 'Presidential', 'Suite', 
            'Family', 'Ocean View', 'Mountain View', 'City View', 'Bussiness'
        ];
        
        for ($i = 1; $i <= 20; $i++) {
            $type = $faker->randomElement($roomNames);
            $rooms->push(\App\Models\Room::create([
                'name' => $type . ' Room ' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'description' => $faker->paragraph(3),
                'price_per_night' => $faker->randomElement([350000, 500000, 750000, 850000, 1000000, 1500000, 2000000]),
                'capacity' => $faker->numberBetween(1, 4),
                'image' => 'https://placehold.co/800x600?text=' . urlencode($type . '+Room+' . $i)
            ]));
        }

        // Create Bookings (Simulate long history of bookings)
        foreach ($rooms as $room) {
            // Generate 8 bookings per room
            $startDate = \Carbon\Carbon::now()->subDays(60);
            
            for ($b = 0; $b < 8; $b++) {
                // Gap between bookings
                $gap = $faker->numberBetween(1, 7);
                $checkin = $startDate->copy()->addDays($gap);
                
                // Duration of stay
                $nights = $faker->numberBetween(1, 4);
                $checkout = $checkin->copy()->addDays($nights);
                
                $status = 'confirmed';
                if ($checkin->isPast() && $checkout->isPast()) {
                    $status = $faker->randomElement(['confirmed', 'confirmed', 'confirmed', 'cancelled']);
                } else if ($checkin->isFuture()) {
                    $status = $faker->randomElement(['pending', 'confirmed']);
                }

                $customer = $customers->random();
                $booking = \App\Models\Booking::create([
                    'booking_code' => 'BOOK-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
                    'user_id' => $customer->id,
                    'checkin_date' => $checkin->toDateString(),
                    'checkout_date' => $checkout->toDateString(),
                    'total_price' => $room->price_per_night * $nights,
                    'status' => $status,
                ]);

                \App\Models\BookingDetail::create([
                    'booking_id' => $booking->id,
                    'room_id' => $room->id,
                    'price' => $room->price_per_night,
                    'nights' => $nights,
                ]);

                // Next iteration starts after checkout
                $startDate = $checkout;
            }
        }
    }
}
