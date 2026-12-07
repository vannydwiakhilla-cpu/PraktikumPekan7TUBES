<?php

namespace Database\Seeders;

use App\Models\BlokParkir;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class BlokParkirSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        foreach (['A', 'B', 'C', 'D'] as $huruf) {
            BlokParkir::create([
                'nama_blok' => 'Blok ' . $huruf,
                'lokasi'    => $faker->randomElement(['Lantai 1', 'Lantai 2', 'Basement', 'Area Timur', 'Area Barat']),
                'kapasitas' => 10,
            ]);
        }
    }
}
