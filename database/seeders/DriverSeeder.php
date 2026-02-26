<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('drivers')->insert([
            [
                'name' => 'Driver 1',
                'latitude' => 28.6139,
                'longitude' => 77.2090,
                'is_available' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Driver 2',
                'latitude' => 28.6200,
                'longitude' => 77.2100,
                'is_available' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Driver 3 (Unavailable)',
                'latitude' => 28.6100,
                'longitude' => 77.2000,
                'is_available' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Driver 4',
                'latitude' => 28.6150,
                'longitude' => 77.2050,
                'is_available' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Driver 5',
                'latitude' => 28.6090,
                'longitude' => 77.1900,
                'is_available' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Driver 6',
                'latitude' => 28.7000,
                'longitude' => 77.3000,
                'is_available' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}