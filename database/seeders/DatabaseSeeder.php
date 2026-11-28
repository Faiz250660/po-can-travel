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

        // [kota A, kota B, jarak km] -> otomatis dibuat dua arah
        $pairs = [
            ['Semarang', 'Jakarta', 450],   ['Semarang', 'Surabaya', 350],
            ['Semarang', 'Yogyakarta', 120], ['Semarang', 'Bandung', 380],
            ['Semarang', 'Solo', 100],      ['Semarang', 'Malang', 430],
            ['Jakarta', 'Surabaya', 780],   ['Jakarta', 'Yogyakarta', 560],
            ['Jakarta', 'Bandung', 150],    ['Jakarta', 'Solo', 530],
            ['Jakarta', 'Malang', 850],     ['Surabaya', 'Yogyakarta', 320],
            ['Surabaya', 'Bandung', 680],   ['Surabaya', 'Solo', 260],
            ['Surabaya', 'Malang', 90],     ['Yogyakarta', 'Bandung', 430],
            ['Yogyakarta', 'Solo', 65],     ['Yogyakarta', 'Malang', 360],
            ['Bandung', 'Solo', 450],       ['Bandung', 'Malang', 770],
            ['Solo', 'Malang', 270],
        ];

        $i = 0;
        foreach ($pairs as [$a, $b, $km]) {
            $minutes = (int) round($km / 55 * 60);
            $price   = max(50000, (int) round($km * 550 / 5000) * 5000);

            foreach ([[$a, $b], [$b, $a]] as [$origin, $dest]) {
                $route = BusRoute::create([
                    'origin' => $origin, 'destination' => $dest,
                    'distance_km' => $km, 'duration_minutes' => $minutes,
                ]);

                for ($day = 0; $day < 30; $day++) {
                    foreach (['08:00', '14:00', '20:00'] as $j => $time) {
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
                $i++;
            }
        }
    }
}
