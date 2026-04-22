<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@smartcashier.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Cashier user
        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@smartcashier.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);
    }
}
