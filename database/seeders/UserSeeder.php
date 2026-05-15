<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Andi Rachman',
                'email'    => 'admin@konstruksipro.id',
                'password' => Hash::make('Admin@123'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Roni Firmansyah',
                'email'    => 'manager@konstruksipro.id',
                'password' => Hash::make('Mgr@123'),
                'role'     => 'manager',
            ],
            [
                'name'     => 'Dian Kusuma',
                'email'    => 'staff@konstruksipro.id',
                'password' => Hash::make('Staff@123'),
                'role'     => 'staff',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
