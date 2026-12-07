<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 5 akun dummy (password: "password", disimpan dalam bentuk hash)
        for ($i = 0; $i < 5; $i++) {
            User::create([
                'name'     => $faker->name,
                'email'    => $faker->unique()->safeEmail,
                'password' => Hash::make('password'),
            ]);
        }

        // 1 akun admin (email & password tetap); aman dijalankan berulang
        User::updateOrCreate(
            ['email' => 'admin@parktrack.test'],
            [
                'name'     => 'Admin ParkTrack',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
