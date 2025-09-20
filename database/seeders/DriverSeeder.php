<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    public function run()
    {
        $users = User::factory(5)->create(['role' => 'driver']);

        foreach ($users as $user) {
            Driver::create([
                'user_id' => $user->id,
                'license_number' => 'LIC-' . strtoupper(Str::random(6)),
                'vehicle_info' => 'Toyota Prius',
                'status' => 'active'
            ]);
        }
    }
}
