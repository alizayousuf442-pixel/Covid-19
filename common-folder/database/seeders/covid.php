<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\CovidTest; 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use App\Models\User;

class covid extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $users = User::all();

        $hospitals = [
            'City Hospital - Karachi',
            'National Health Center - Lahore',
            'HealthPlus Medical Center - Lahore',
        ];

        $symptomOptions = [
            'Fever',
            'Cough',
            'Fatigue',
            'Shortness of Breath',
            'Loss of Smell',
        ];

        foreach ($users as $user) {
            CovidTest::create([
                'user_id'    => $user->id,
                'fname'      => $faker->firstName,
                'cnic'       => $faker->numerify('#####-#######-#'),
                'phone'      => $faker->phoneNumber,
                'email'      => $faker->unique()->safeEmail,
                'address'    => $faker->address,
                'test_date'  => $faker->date(),
                'symptoms'   => json_encode($faker->randomElements($symptomOptions, rand(1, 3))),
                'hospital'   => $faker->randomElement($hospitals),
                'cnic_image' => 'uploads/cnic_images/sample.jpg', // use static or dummy image
                'status'     => $faker->randomElement(['Pending', 'Approved', 'Rejected']),
            ]);
        }
    }
}



