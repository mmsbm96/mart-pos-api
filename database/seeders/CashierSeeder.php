<?php

namespace Database\Seeders;

use App\Models\Cashier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CashierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Additional cashiers can be created here if needed
        // The main cashiers are already created in UserSeeder
        $cashiers = [
            [
                'user_id' => 4,
                'name' => 'Michael Johnson',
                'employee_id' => 'EMP004',
                'phone' => '555-0004',
                'status' => 'active',
            ],
            [
                'user_id' => 5,
                'name' => 'Sarah Williams',
                'employee_id' => 'EMP005',
                'phone' => '555-0005',
                'status' => 'active',
            ],
        ];

        foreach ($cashiers as $cashier) {
            // Check if user exists before creating cashier
            if (\App\Models\User::find($cashier['user_id'])) {
                Cashier::updateOrCreate(
                    ['employee_id' => $cashier['employee_id']],
                    $cashier
                );
            }
        }
    }
}
