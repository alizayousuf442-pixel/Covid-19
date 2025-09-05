<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call both seeders
        $this->call([
           
            UserSeeder::class,
          
        VaccineRegisterSeeder::class,
         covid::class,
           HospitalSeeder::class,
        ]);
    }
}
