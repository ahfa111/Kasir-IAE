<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run()
    {
        \App\Models\User::create([
            'name' => 'Manager Gressoy',
            'role' => 'manager',
            'email' => 'manager@gressoy.com',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'name' => 'Kasir Gressoy',
            'role' => 'cashier',
            'email' => 'kasir@gressoy.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
