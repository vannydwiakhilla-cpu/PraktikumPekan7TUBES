<?php

namespace Database\Seeders;

use App\Models\BlokParkir;
use App\Models\SlotParkir;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SlotParkirSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        foreach (BlokParkir::all() as $blok) {
            $huruf = substr($blok->nama_blok, -1);

            for ($i = 1; $i <= $blok->kapasitas; $i++) {
                $status = $faker->randomElement(['tersedia', 'tersedia', 'terisi', 'dipesan']);

                SlotParkir::create([
                    'blok_parkir_id'  => $blok->id,
                    'kode_slot'       => sprintf('%s-%02d', $huruf, $i),
                    'status'          => $status,
            
                    'jarak_sensor_cm' => $status === 'terisi'
                        ? $faker->numberBetween(5, 40)
                        : $faker->numberBetween(100, 300),
                ]);
            }
        }
    }
}
