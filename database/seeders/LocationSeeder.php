<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run()
    {
        Location::insert([
            ['latitude' => 33.8938, 'longitude' => 35.5018, 'address' => 'Beirut Downtown'],
            ['latitude' => 34.005, 'longitude' => 36.200, 'address' => 'Tripoli Center'],
        ]);
    }
}
