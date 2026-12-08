<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Access;
use Illuminate\Database\Seeder;

/**
 * Dummy users for testing. Every account uses the password:  password
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // name, email, role
            ['Super Admin',    'superadmin@example.com', Access::SUPER_ADMIN],
            ['Aarav Admin',    'admin@example.com',      'Admin'],
            ['Meera Manager',  'manager@example.com',    'Manager'],
            ['Rohan User',     'user@example.com',       'User'],

            ['Priya Sharma',   'priya@example.com',      'Manager'],
            ['Karan Patel',    'karan@example.com',      'User'],
            ['Ananya Iyer',    'ananya@example.com',     'User'],
            ['Vikram Singh',   'vikram@example.com',     'User'],
            ['Sneha Desai',    'sneha@example.com',      'User'],
            ['Arjun Nair',     'arjun@example.com',      'User'],
            ['Isha Verma',     'isha@example.com',       'User'],
            ['Dev Mehta',      'dev@example.com',        'User'],
        ];

        foreach ($users as [$name, $email, $role]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password']
            );

            $user->syncRoles([$role]);
        }
    }
}
