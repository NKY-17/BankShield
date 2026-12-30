<?php

namespace Database\Seeders;

use App\Models\BranchAtm;
use Illuminate\Database\Seeder;

class BranchAtmSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'code' => 'DHK-BR-001',
                'name' => 'Motijheel Demo Branch',
                'type' => 'branch',
                'address' => 'Motijheel Commercial Area, Dhaka',
                'latitude' => 23.7330,
                'longitude' => 90.4172,
                'phone' => '+880 2 00000001',
                'opening_hours' => 'Sunday - Thursday, 10:00 AM - 4:00 PM',
                'is_24_hours' => false,
                'description' => 'Demo branch location for the BankShield project.',
            ],
            [
                'code' => 'DHK-BR-002',
                'name' => 'Gulshan Demo Branch',
                'type' => 'branch',
                'address' => 'Gulshan Avenue, Gulshan, Dhaka',
                'latitude' => 23.7925,
                'longitude' => 90.4078,
                'phone' => '+880 2 00000002',
                'opening_hours' => 'Sunday - Thursday, 10:00 AM - 4:00 PM',
                'is_24_hours' => false,
                'description' => 'Demo branch location for the BankShield project.',
            ],
            [
                'code' => 'DHK-BR-003',
                'name' => 'Dhanmondi Demo Branch',
                'type' => 'branch',
                'address' => 'Road 27, Dhanmondi, Dhaka',
                'latitude' => 23.7461,
                'longitude' => 90.3760,
                'phone' => '+880 2 00000003',
                'opening_hours' => 'Sunday - Thursday, 10:00 AM - 4:00 PM',
                'is_24_hours' => false,
                'description' => 'Demo branch location for the BankShield project.',
            ],
            [
                'code' => 'DHK-BR-004',
                'name' => 'Uttara Demo Branch',
                'type' => 'branch',
                'address' => 'Sector 7, Uttara, Dhaka',
                'latitude' => 23.8740,
                'longitude' => 90.3984,
                'phone' => '+880 2 00000004',
                'opening_hours' => 'Sunday - Thursday, 10:00 AM - 4:00 PM',
                'is_24_hours' => false,
                'description' => 'Demo branch location for the BankShield project.',
            ],
            [
                'code' => 'DHK-ATM-001',
                'name' => 'Banani Demo ATM',
                'type' => 'atm',
                'address' => 'Road 11, Banani, Dhaka',
                'latitude' => 23.7937,
                'longitude' => 90.4043,
                'phone' => null,
                'opening_hours' => 'Open 24 hours',
                'is_24_hours' => true,
                'description' => 'Demo ATM location for the BankShield project.',
            ],
            [
                'code' => 'DHK-ATM-002',
                'name' => 'Mirpur Demo ATM',
                'type' => 'atm',
                'address' => 'Mirpur 10, Dhaka',
                'latitude' => 23.8067,
                'longitude' => 90.3686,
                'phone' => null,
                'opening_hours' => 'Open 24 hours',
                'is_24_hours' => true,
                'description' => 'Demo ATM location for the BankShield project.',
            ],
            [
                'code' => 'DHK-ATM-003',
                'name' => 'Farmgate Demo ATM',
                'type' => 'atm',
                'address' => 'Farmgate, Dhaka',
                'latitude' => 23.7578,
                'longitude' => 90.3890,
                'phone' => null,
                'opening_hours' => 'Open 24 hours',
                'is_24_hours' => true,
                'description' => 'Demo ATM location for the BankShield project.',
            ],
            [
                'code' => 'DHK-ATM-004',
                'name' => 'Bashundhara Demo ATM',
                'type' => 'atm',
                'address' => 'Bashundhara Residential Area, Dhaka',
                'latitude' => 23.8151,
                'longitude' => 90.4255,
                'phone' => null,
                'opening_hours' => 'Open 24 hours',
                'is_24_hours' => true,
                'description' => 'Demo ATM location for the BankShield project.',
            ],
        ];

        foreach ($locations as $location) {
            BranchAtm::updateOrCreate(
                ['code' => $location['code']],
                array_merge($location, ['city' => 'Dhaka', 'status' => 'active'])
            );
        }
    }
}
