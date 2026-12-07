<?php

namespace Database\Seeders;

use App\Models\Denda;
use App\Models\Reservasi;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class DendaSeeder extends Seeder
{
    public function run(): void
    {
        $faker        = Faker::create('id_ID');
        $reservasiIds = Reservasi::pluck('id')->all();

        for ($i = 0; $i < 10; $i++) {
            Denda::create([
                'reservasi_id'  => $faker->randomElement($reservasiIds),
                'jumlah_denda'  => $faker->randomElement([10000, 20000, 30000, 50000]),
                'alasan'        => $faker->randomElement([
                    'Melebihi durasi parkir',
                    'Parkir di luar slot',
                    'Tidak check-in sesuai waktu reservasi',
                ]),
                'status_bayar'  => $faker->randomElement(['belum_bayar', 'lunas']),
                'tanggal_denda' => $faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            ]);
        }
    }
}
