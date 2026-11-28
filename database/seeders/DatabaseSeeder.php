<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\BusRoute;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Admin PO CAN', 'email' => 'admin@pocan.test', 'phone' => '081234567890',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);
        User::forceCreate([
            'name' => 'Budi Santoso', 'email' => 'budi@pocan.test', 'phone' => '081298765432',
            'password' => Hash::make('password'), 'role' => 'customer',
        ]);

        $buses = [
            Bus::create(['name' => 'CAN Eksekutif 01', 'plate_number' => 'H 1001 CN', 'bus_class' => 'Eksekutif', 'total_seats' => 32, 'facilities' => 'AC, Reclining Seat, Toilet, USB Charger']),
            Bus::create(['name' => 'CAN Bisnis 02', 'plate_number' => 'H 1002 CN', 'bus_class' => 'Bisnis', 'total_seats' => 40, 'facilities' => 'AC, Reclining Seat']),
            Bus::create(['name' => 'CAN Sleeper 03', 'plate_number' => 'H 1003 CN', 'bus_class' => 'Sleeper', 'total_seats' => 20, 'facilities' => 'AC, Full Flat Bed, Selimut, Toilet']),
        ];

        // [asal, tujuan, jarak km, durasi menit, harga]
      $routes = [
    ['Semarang', 'Jakarta', 450, 480, 250000],
    ['Jakarta', 'Semarang', 450, 480, 250000],
    ['Semarang', 'Surabaya', 350, 360, 180000],
    ['Surabaya', 'Semarang', 350, 360, 180000],
    ['Semarang', 'Yogyakarta', 120, 180, 90000],
    ['Yogyakarta', 'Semarang', 120, 180, 90000],
    ['Semarang', 'Bandung', 380, 420, 220000],
    ['Bandung', 'Semarang', 380, 420, 220000],
    ['Semarang', 'Solo', 100, 150, 70000],
    ['Solo', 'Semarang', 100, 150, 70000],
    ['Jakarta', 'Bandung', 150, 180, 100000],
    ['Bandung', 'Jakarta', 150, 180, 100000],
    ['Surabaya', 'Malang', 90, 120, 60000],
    ['Malang', 'Surabaya', 90, 120, 60000],
];

        foreach ($routes as $i => [$origin, $dest, $km, $minutes, $price]) {
            $route = BusRoute::create([
                'origin' => $origin, 'destination' => $dest,
                'distance_km' => $km, 'duration_minutes' => $minutes,
            ]);

            for ($day = 0; $day < 7; $day++) {
                foreach (['08:00', '20:00'] as $j => $time) {
                    $departure = now()->addDays($day)->setTimeFromTimeString($time);
                    Schedule::create([
                        'bus_id'       => $buses[($i + $j) % 3]->id,
                        'bus_route_id' => $route->id,
                        'departure_at' => $departure,
                        'arrival_at'   => $departure->copy()->addMinutes($minutes),
                        'price'        => $price,
                        'status'       => 'scheduled',
                    ]);
                }
            }
        }
    }
}
