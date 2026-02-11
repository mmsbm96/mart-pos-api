<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cashier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password123'),
                'employee_id' => 'EMP001',
                'phone' => '555-0001',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password123'),
                'employee_id' => 'EMP002',
                'phone' => '555-0002',
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'password' => Hash::make('password123'),
                'employee_id' => 'EMP003',
                'phone' => '555-0003',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'],
            ]);

            // Create associated cashier
            Cashier::create([
                'user_id' => $user->id,
                'name' => $userData['name'],
                'employee_id' => $userData['employee_id'],
                'phone' => $userData['phone'],
                'status' => 'active',
            ]);
        }
    }
}
