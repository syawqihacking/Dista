<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Ship;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // === ADMIN USER ===
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@ptsumekar.id',
            'phone' => '08112233445',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // === TEST USER ===
        User::factory()->create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'phone' => '08567890123',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // === KAPAL ===
        $ships = [
            [
                'name' => 'KM Sabuk Nusantara 92',
                'type' => 'Ferry',
                'capacity_economy' => 200,
                'capacity_business' => 50,
                'capacity_vip' => 20,
                'description' => 'Kapal ferry utama rute Sumenep-Kangean dengan kapasitas besar dan fasilitas lengkap.',
            ],
            [
                'name' => 'KM Sangke Palang',
                'type' => 'Ferry',
                'capacity_economy' => 150,
                'capacity_business' => 40,
                'capacity_vip' => 15,
                'description' => 'Kapal ferry reguler untuk rute antar pulau Madura dan sekitarnya.',
            ],
            [
                'name' => 'SB Bahari Express',
                'type' => 'Speedboat',
                'capacity_economy' => 80,
                'capacity_business' => 20,
                'capacity_vip' => 0,
                'description' => 'Speedboat cepat untuk perjalanan singkat antar pulau.',
            ],
        ];

        foreach ($ships as $shipData) {
            Ship::create($shipData);
        }

        // === RUTE ===
        $routes = [
            [
                'origin_port' => 'Sumenep',
                'destination_port' => 'Kangean',
                'origin_code' => 'SMP',
                'destination_code' => 'KGN',
                'estimated_duration_minutes' => 360,
                'distance_km' => 125.50,
            ],
            [
                'origin_port' => 'Sumenep',
                'destination_port' => 'Sapeken',
                'origin_code' => 'SMP',
                'destination_code' => 'SPK',
                'estimated_duration_minutes' => 480,
                'distance_km' => 180.00,
            ],
            [
                'origin_port' => 'Sumenep',
                'destination_port' => 'Bali',
                'origin_code' => 'SMP',
                'destination_code' => 'DPS',
                'estimated_duration_minutes' => 720,
                'distance_km' => 350.00,
            ],
            [
                'origin_port' => 'Sumenep',
                'destination_port' => 'Surabaya',
                'origin_code' => 'SMP',
                'destination_code' => 'SUB',
                'estimated_duration_minutes' => 240,
                'distance_km' => 160.00,
            ],
            [
                'origin_port' => 'Kangean',
                'destination_port' => 'Sapeken',
                'origin_code' => 'KGN',
                'destination_code' => 'SPK',
                'estimated_duration_minutes' => 180,
                'distance_km' => 65.00,
            ],
        ];

        foreach ($routes as $routeData) {
            Route::create($routeData);
        }

        // === JADWAL ===
        $allShips = Ship::all();
        $allRoutes = Route::all();

        $scheduleData = [
            ['ship_index' => 0, 'route_index' => 0, 'date' => '2026-06-01', 'dep' => '10:00', 'arr' => '16:00', 'eco' => 90000, 'bis' => 150000, 'vip' => 250000],
            ['ship_index' => 1, 'route_index' => 1, 'date' => '2026-06-01', 'dep' => '08:00', 'arr' => '16:00', 'eco' => 100000, 'bis' => 175000, 'vip' => 300000],
            ['ship_index' => 0, 'route_index' => 2, 'date' => '2026-06-02', 'dep' => '06:00', 'arr' => '18:00', 'eco' => 150000, 'bis' => 250000, 'vip' => 400000],
            ['ship_index' => 2, 'route_index' => 3, 'date' => '2026-06-02', 'dep' => '09:00', 'arr' => '13:00', 'eco' => 110000, 'bis' => 200000, 'vip' => 350000],
            ['ship_index' => 1, 'route_index' => 4, 'date' => '2026-06-03', 'dep' => '07:00', 'arr' => '10:00', 'eco' => 75000, 'bis' => 125000, 'vip' => 200000],
            ['ship_index' => 0, 'route_index' => 0, 'date' => '2026-06-05', 'dep' => '10:00', 'arr' => '16:00', 'eco' => 90000, 'bis' => 150000, 'vip' => 250000],
            ['ship_index' => 2, 'route_index' => 1, 'date' => '2026-06-07', 'dep' => '08:00', 'arr' => '16:00', 'eco' => 105000, 'bis' => 180000, 'vip' => 310000],
            ['ship_index' => 1, 'route_index' => 3, 'date' => '2026-06-10', 'dep' => '14:00', 'arr' => '18:00', 'eco' => 110000, 'bis' => 200000, 'vip' => 350000],
        ];

        foreach ($scheduleData as $data) {
            $ship = $allShips[$data['ship_index']];
            $route = $allRoutes[$data['route_index']];

            Schedule::create([
                'ship_id' => $ship->id,
                'route_id' => $route->id,
                'departure_date' => $data['date'],
                'departure_time' => $data['dep'],
                'arrival_time' => $data['arr'],
                'price_economy' => $data['eco'],
                'price_business' => $data['bis'],
                'price_vip' => $data['vip'],
                'available_economy' => $ship->capacity_economy,
                'available_business' => $ship->capacity_business,
                'available_vip' => $ship->capacity_vip,
                'status' => 'aktif',
            ]);
        }

        // === SAMPLE BOOKINGS ===
        $admin = User::where('email', 'admin@ptsumekar.id')->first();
        $user = User::where('email', 'ahmad@example.com')->first();
        $schedules = Schedule::all();

        if ($admin && $user && $schedules->isNotEmpty()) {
            $bookingSeeds = [
                ['status' => 'pending', 'payment_status' => 'pending', 'method' => 'bank_transfer', 'passengers' => 2],
                ['status' => 'confirmed', 'payment_status' => 'verified', 'method' => 'bank_transfer', 'passengers' => 1],
                ['status' => 'cancelled', 'payment_status' => 'rejected', 'method' => 'ewallet', 'passengers' => 1],
            ];

            foreach ($bookingSeeds as $seed) {
                $schedule = $schedules->random();
                $ticketClass = 'ekonomi';
                $passengerCount = $seed['passengers'];
                $subtotal = $schedule->getPriceForClass($ticketClass) * $passengerCount;
                $serviceFee = 15000;

                $booking = Booking::create([
                    'booking_code' => Booking::generateBookingCode(),
                    'user_id' => $user->id,
                    'schedule_id' => $schedule->id,
                    'ticket_class' => $ticketClass,
                    'passenger_count' => $passengerCount,
                    'subtotal' => $subtotal,
                    'service_fee' => $serviceFee,
                    'total_amount' => $subtotal + $serviceFee,
                    'status' => $seed['status'],
                    'expires_at' => now()->addHours(24),
                ]);

                $passengers = Passenger::factory()->count($passengerCount)->create([
                    'user_id' => $user->id,
                ]);

                $seatNumber = 1;
                foreach ($passengers as $passenger) {
                    $booking->passengers()->attach($passenger->id, [
                        'seat_number' => 'E-'.str_pad((string) $seatNumber, 2, '0', STR_PAD_LEFT),
                    ]);
                    $seatNumber++;
                }

                Payment::create([
                    'booking_id' => $booking->id,
                    'method' => $seed['method'],
                    'bank_name' => $seed['method'] === 'bank_transfer' ? 'BCA' : null,
                    'account_number' => '1234567890',
                    'account_name' => $user->name,
                    'amount' => $booking->total_amount,
                    'status' => $seed['payment_status'],
                    'verified_by' => $seed['payment_status'] !== 'pending' ? $admin->id : null,
                    'verified_at' => $seed['payment_status'] !== 'pending' ? now() : null,
                    'admin_notes' => $seed['payment_status'] === 'rejected' ? 'Bukti pembayaran tidak valid.' : null,
                ]);

                if ($seed['status'] === 'confirmed') {
                    foreach ($passengers as $passenger) {
                        Ticket::create([
                            'booking_id' => $booking->id,
                            'passenger_id' => $passenger->id,
                            'ticket_code' => Ticket::generateTicketCode(),
                            'status' => 'active',
                        ]);
                    }
                }

                $field = "available_{$ticketClass}";
                if ($schedule->{$field} >= $passengerCount) {
                    $schedule->decrement($field, $passengerCount);
                }
            }
        }
    }
}
