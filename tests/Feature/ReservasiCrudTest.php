<?php

namespace Tests\Feature;

use App\Models\BlokParkir;
use App\Models\Reservasi;
use App\Models\SlotParkir;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReservasiCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::create(['name' => 'Budi', 'email' => 'budi@test.id', 'password' => 'password']);
    }

    private function buatSlot(string $kode = 'A-01', string $status = 'tersedia'): SlotParkir
    {
        $blok = BlokParkir::firstOrCreate(['nama_blok' => 'Blok A'], ['lokasi' => 'Lantai 1', 'kapasitas' => 10]);

        return SlotParkir::create(['blok_parkir_id' => $blok->id, 'kode_slot' => $kode, 'status' => $status, 'jarak_sensor_cm' => 200]);
    }

    private function dataValid(SlotParkir $slot, array $ganti = []): array
    {
        return array_merge([
            'slot_parkir_id' => $slot->id,
            'nama_pemesan'   => 'Budi Santoso',
            'no_hp'          => '081234567890',
            'plat_nomor'     => 'D 1234 ABC',
            'waktu_masuk'    => now()->addDay()->format('Y-m-d\TH:i'),
            'durasi_jam'     => 3,
            'bukti_bayar'    => UploadedFile::fake()->image('bukti.jpg', 400, 300)->size(300),
        ], $ganti);
    }

    private function buatReservasi(SlotParkir $slot, ?User $pemilik = null, array $ganti = []): Reservasi
    {
        return Reservasi::create(array_merge([
            'kode_reservasi' => 'RSV-' . random_int(100000, 999999), 'slot_parkir_id' => $slot->id,
            'user_id' => ($pemilik ?? $this->user)->id, 'nama_pemesan' => 'Budi', 'no_hp' => '0812000111',
            'plat_nomor' => 'D 1 AB', 'waktu_masuk' => now(), 'durasi_jam' => 2, 'biaya_reservasi' => 4000, 'status' => 'aktif',
        ], $ganti));
    }

    public function test_halaman_reservasi_butuh_login(): void
    {
        $this->get('/reservasi')->assertRedirect('/login');
        $this->get('/reservasi/create')->assertRedirect('/login');
        $this->post('/reservasi', [])->assertRedirect('/login');
    }

    public function test_membuat_reservasi_menyimpan_file_dan_path_di_database(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot();

        $this->actingAs($this->user)->post('/reservasi', $this->dataValid($slot))
            ->assertRedirect(route('reservasi.index'))->assertSessionHas('success');

        $r = Reservasi::firstOrFail();
        $this->assertStringStartsWith('bukti_bayar/', $r->bukti_bayar);
        Storage::disk('public')->assertExists($r->bukti_bayar);
        $this->assertSame(6000, $r->biaya_reservasi);
        $this->assertSame('aktif', $r->status);
        $this->assertSame('dipesan', $slot->fresh()->status);
    }

    public function test_pdf_diterima_sebagai_bukti_bayar(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot();

        $this->actingAs($this->user)->post('/reservasi', $this->dataValid($slot, ['bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 200, 'application/pdf')]))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservasi', 1);
    }

    public function test_validasi_file_wajib_jenis_dan_ukuran(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot();
        $this->actingAs($this->user);

        $this->post('/reservasi', $this->dataValid($slot, ['bukti_bayar' => null]))->assertSessionHasErrors('bukti_bayar');
        $this->post('/reservasi', $this->dataValid($slot, ['bukti_bayar' => UploadedFile::fake()->create('virus.exe', 50, 'application/octet-stream')]))->assertSessionHasErrors('bukti_bayar');
        $this->post('/reservasi', $this->dataValid($slot, ['bukti_bayar' => UploadedFile::fake()->image('besar.jpg')->size(3000)]))->assertSessionHasErrors('bukti_bayar');
        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_pesan_galat_tampil_di_bawah_input(): void
    {
        $slot = $this->buatSlot();

        $this->actingAs($this->user)->from('/reservasi/create')->followingRedirects()
            ->post('/reservasi', $this->dataValid($slot, ['bukti_bayar' => UploadedFile::fake()->image('besar.jpg')->size(3000), 'nama_pemesan' => '']))
            ->assertOk()->assertSee('Ukuran Bukti pembayaran maksimal 2 MB.')->assertSee('Nama pemesan wajib diisi.');
    }

    public function test_slot_yang_tidak_tersedia_ditolak(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot('A-02', 'terisi');

        $this->actingAs($this->user)->post('/reservasi', $this->dataValid($slot))->assertSessionHasErrors('slot_parkir_id');
    }

    public function test_daftar_hanya_milik_user_dengan_pagination_dan_thumbnail(): void
    {
        Storage::fake('public');
        $lain = User::create(['name' => 'Lain', 'email' => 'lain@test.id', 'password' => 'password']);
        $slot = $this->buatSlot();
        for ($i = 1; $i <= 7; $i++) {
            $this->buatReservasi($slot, null, ['nama_pemesan' => "Pemesan {$i}", 'bukti_bayar' => "bukti_bayar/f{$i}.jpg"]);
        }
        $this->buatReservasi($slot, $lain, ['nama_pemesan' => 'Orang Lain']);

        $this->actingAs($this->user)->get('/reservasi')->assertOk()
            ->assertSee('Total reservasi: 7')->assertSee('Berikutnya')->assertDontSee('Orang Lain')
            ->assertSee('storage/bukti_bayar/f7.jpg', false);
        $this->actingAs($this->user)->get('/reservasi?page=2')->assertOk()->assertSee('Pemesan 1')->assertDontSee('Pemesan 7');
    }

    public function test_detail_menampilkan_bukti_bayar(): void
    {
        $r = $this->buatReservasi($this->buatSlot(), null, ['bukti_bayar' => 'bukti_bayar/abc.png']);

        $this->actingAs($this->user)->get(route('reservasi.show', $r))->assertOk()
            ->assertSee($r->kode_reservasi)->assertSee('storage/bukti_bayar/abc.png', false);
    }

    public function test_update_tanpa_file_baru_mempertahankan_file_lama(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot();
        $this->actingAs($this->user)->post('/reservasi', $this->dataValid($slot));
        $r = Reservasi::firstOrFail();
        $lama = $r->bukti_bayar;

        $this->put(route('reservasi.update', $r), $this->dataValid($slot, ['bukti_bayar' => null, 'status' => 'selesai', 'durasi_jam' => 5]))
            ->assertRedirect(route('reservasi.index'))->assertSessionHas('success');

        $r->refresh();
        $this->assertSame($lama, $r->bukti_bayar);
        $this->assertSame('selesai', $r->status);
        $this->assertSame(10000, $r->biaya_reservasi);
        $this->assertSame('tersedia', $slot->fresh()->status); // reservasi selesai -> slot dibebaskan
        Storage::disk('public')->assertExists($lama);
    }

    public function test_update_dengan_file_baru_menghapus_file_lama(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot();
        $this->actingAs($this->user)->post('/reservasi', $this->dataValid($slot));
        $r = Reservasi::firstOrFail();
        $lama = $r->bukti_bayar;

        $this->put(route('reservasi.update', $r), $this->dataValid($slot, [
            'status' => 'aktif', 'bukti_bayar' => UploadedFile::fake()->create('baru.pdf', 100, 'application/pdf'),
        ]))->assertRedirect(route('reservasi.index'));

        $r->refresh();
        $this->assertNotSame($lama, $r->bukti_bayar);
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($r->bukti_bayar);
    }

    public function test_status_harus_salah_satu_nilai_yang_valid(): void
    {
        $r = $this->buatReservasi($this->buatSlot());

        $this->actingAs($this->user)->put(route('reservasi.update', $r), [
            'nama_pemesan' => 'A', 'no_hp' => '0812345678', 'plat_nomor' => 'D 1 AB', 'waktu_masuk' => now()->format('Y-m-d\TH:i'),
            'durasi_jam' => 1, 'status' => 'ngawur',
        ])->assertSessionHasErrors('status');
    }

    public function test_hapus_reservasi_menghapus_file_dan_membebaskan_slot(): void
    {
        Storage::fake('public');
        $slot = $this->buatSlot();
        $this->actingAs($this->user)->post('/reservasi', $this->dataValid($slot));
        $r = Reservasi::firstOrFail();
        $file = $r->bukti_bayar;

        $this->delete(route('reservasi.destroy', $r))->assertRedirect(route('reservasi.index'))->assertSessionHas('success');

        $this->assertDatabaseCount('reservasi', 0);
        Storage::disk('public')->assertMissing($file);
        $this->assertSame('tersedia', $slot->fresh()->status);
    }

    public function test_hapus_reservasi_tanpa_file_tidak_error(): void
    {
        $r = $this->buatReservasi($this->buatSlot());

        $this->actingAs($this->user)->delete(route('reservasi.destroy', $r))->assertRedirect(route('reservasi.index'));
        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_user_tidak_bisa_mengakses_reservasi_milik_orang_lain(): void
    {
        $lain = User::create(['name' => 'Lain', 'email' => 'lain@test.id', 'password' => 'password']);
        $r = $this->buatReservasi($this->buatSlot(), $lain);

        $this->actingAs($this->user);
        $this->get(route('reservasi.show', $r))->assertForbidden();
        $this->get(route('reservasi.edit', $r))->assertForbidden();
        $this->delete(route('reservasi.destroy', $r))->assertForbidden();
        $this->assertDatabaseCount('reservasi', 1);
    }
}
