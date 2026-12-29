<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class PermanentAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // Create or find the permanent staff account.
        $staff = User::firstOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'BankShield Staff',
                'password' => 'Staff@12345',
                'role' => 'staff',
            ]
        );

        // Ensure staff access is enabled.
        $staff->forceFill(['is_staff' => true])->save();

        // Create the permanent customer account if it does not exist.
        User::firstOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'BankShield Customer',
                'password' => 'Customer@12345',
                'role' => 'customer',
            ]
        );
    }
}
