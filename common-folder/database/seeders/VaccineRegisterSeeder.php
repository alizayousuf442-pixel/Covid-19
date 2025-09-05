<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\VaccineRegister;
use Faker\Factory as Faker;

class VaccineRegisterSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $users = User::all();

        foreach ($users as $user) {
            VaccineRegister::create([
                'user_id'    => $user->id,
                'fname'      => $faker->firstName,
                'lname'      => $faker->lastName,
                'cnic'       => $faker->unique()->numerify('#####-#######-#'),
                'age'        => $faker->numberBetween(18, 80),
                'location'   => $faker->city,
                'vaccine'    => $faker->randomElement(['Pfizer', 'Moderna', 'AstraZeneca', 'Sinopharm']),
                'date'       => $faker->date(),
                'cnic_image' => 'uploads/cnic/' . $faker->image('public/uploads/cnic', 400, 300, null, false),
            ]);
        }
    }
}
