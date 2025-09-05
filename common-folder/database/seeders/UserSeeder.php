<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
User::updateOrCreate(
    ['email' => 'hospital@example.com'], 
    [
        'name' => 'Hospital User',
        'password' => bcrypt('password'),
        'role' => 2,
        'is_admin' => 0,
    ]
);

        // Create one fixed admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'is_admin' => 1,
                'role' => 1,  // admin role
            ]
        );

                if (User::count() < 101) { 
            for ($i = 0; $i < 100; $i++) {
               
                $rand = rand(1, 100);
                if ($rand <= 10) {
                    $role = 1;  // admin
                    $isAdmin = 1;
                } elseif ($rand <= 30) {
                    $role = 2;  // hospital
                    $isAdmin = 0;
                } else {
                    $role = 0;  // normal user
                    $isAdmin = 0;
                }

                User::create([
                    'name' => $faker->name,
                    'email' => $faker->unique()->safeEmail,
                    'password' => Hash::make('password123'),
                    'is_admin' => $isAdmin,
                    'role' => $role,
                ]);
            }
        }
    }
}
