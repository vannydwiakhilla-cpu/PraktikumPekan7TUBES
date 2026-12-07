<?php

namespace Database\Seeders;

use App\Models\Reservasi;
use App\Models\SlotParkir;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        $faker   = Faker::create('id_ID');
        $slotIds = SlotParkir::pluck('id')->all();
        $adminId = User::where('email', 'admin@parktrack.test')->value('id');

        for ($i = 0; $i < 15; $i++) {
            Reservasi::create([
                'kode_reservasi'  => $faker->unique()->bothify('RSV-######'),
                'slot_parkir_id'  => $faker->randomElement($slotIds),
                'user_id'         => $i < 8 ? $adminId : null, // 8 reservasi pertama milik admin agar daftar & pagination terisi saat demo
                'nama_pemesan'    => $faker->name,
                'no_hp'           => $faker->phoneNumber,
                'plat_nomor'      => $faker->regexify('D [1-9][0-9]{3} [A-Z]{2,3}'),
                'waktu_masuk'     => $faker->dateTimeBetween('-1 week', '+1 day'),
                'durasi_jam'      => $faker->numberBetween(1, 6),
                'biaya_reservasi' => $faker->randomElement([2000, 3000, 5000]),
                'status'          => $faker->randomElement(['aktif', 'selesai', 'dibatalkan']),
            ]);
        }
    }
}
