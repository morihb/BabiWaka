<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::factory()->create([
            'name' => 'mounir',
            'email' => 'monirhabli8@gmail.com',
            'phone' => '81826800',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::factory(10)->create();
    }
}
