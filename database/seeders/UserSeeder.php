<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'Admin',
            ],
            [
                'name' => 'Supplier User',
                'email' => 'supplier@example.com',
                'password' => Hash::make('password'),
                'role' => 'Supplier',
            ],
            [
                'name' => 'Warehouse User',
                'email' => 'warehouse@example.com',
                'password' => Hash::make('password'),
                'role' => 'Warehouse',
            ],
            [
                'name' => 'KYS User',
                'email' => 'kys@example.com',
                'password' => Hash::make('password'),
                'role' => 'KYS',
            ],
            [
                'name' => 'Employee User',
                'email' => 'employee@example.com',
                'password' => Hash::make('password'),
                'role' => 'Employee',
            ],
            [
                'name' => 'Guest User',
                'email' => 'guest@example.com',
                'password' => Hash::make('password'),
                'role' => 'Guest',
            ],
            [
                'name' => 'Corporate User',
                'email' => 'corporate@example.com',
                'password' => Hash::make('password'),
                'role' => 'Corporate',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                ]
            );

            // Assign role
            $user->assignRole($data['role']);
        }
    }
}
