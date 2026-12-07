<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\SlotParkir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ReservasiController extends Controller
{
    private const PESAN = [
        'required'        => ':attribute wajib diisi.',
        'string'          => ':attribute harus berupa teks.',
        'integer'         => ':attribute harus berupa bilangan bulat.',
        'min'             => ':attribute tidak boleh kurang dari :min.',
        'max'             => ':attribute melebihi batas maksimal.',
        'date'            => ':attribute harus berupa tanggal dan jam yang valid.',
        'in'              => ':attribute yang dipilih tidak valid.',
        'exists'          => ':attribute yang dipilih tidak tersedia.',
        'regex'           => 'Format :attribute tidak valid.',
        'file'            => ':attribute harus berupa berkas yang valid.',
        'mimes'           => ':attribute harus berformat jpg, jpeg, png, atau pdf.',
        'uploaded'        => ':attribute gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        'bukti_bayar.max' => 'Ukuran :attribute maksimal 2 MB.',
    ];

    private const ATRIBUT = [
        'slot_parkir_id' => 'Slot parkir',
        'nama_pemesan'   => 'Nama pemesan',
        'no_hp'          => 'Nomor HP',
        'plat_nomor'     => 'Plat nomor',
        'waktu_masuk'    => 'Waktu masuk',
        'durasi_jam'     => 'Durasi (jam)',
        'status'         => 'Status',
        'bukti_bayar'    => 'Bukti pembayaran',
    ];

    private function aturanUmum(): array
    {
        return [
            'nama_pemesan' => 'required|string|max:255',
            'no_hp'        => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
            'plat_nomor'   => ['required', 'string', 'max:15', 'regex:/^[A-Za-z]{1,2}\s?[0-9]{1,4}\s?[A-Za-z]{0,3}$/'],
            'waktu_masuk'  => 'required|date',
            'durasi_jam'   => 'required|integer|min:1|max:24',
        ];
    }

    private function pastikanPemilik(Reservasi $reservasi): void
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);
    }

    public function index()
    {
        $daftarReservasi = Reservasi::with('slot.blok')
            ->where('user_id', Auth::id())
            ->latest()
            ->latest('id')
            ->paginate(5);

        return view('reservasi.index', compact('daftarReservasi'));
    }

    public function create()
    {
        $slotTersedia = SlotParkir::with('blok')->where('status', 'tersedia')->orderBy('kode_slot')->get();
        return view('reservasi.create', compact('slotTersedia'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturanUmum() + [
            'slot_parkir_id' => ['required', 'integer', Rule::exists('slot_parkir', 'id')->where('status', 'tersedia')],
            'bukti_bayar'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], self::PESAN, self::ATRIBUT);

        $data['bukti_bayar']     = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        $data['user_id']         = Auth::id();
        $data['kode_reservasi']  = $this->buatKode();
        $data['biaya_reservasi'] = $data['durasi_jam'] * Reservasi::TARIF_PER_JAM;
        $data['status']          = 'aktif';

        $reservasi = Reservasi::create($data);
        SlotParkir::whereKey($reservasi->slot_parkir_id)->update(['status' => 'dipesan']);
        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibuat dengan kode ' . $reservasi->kode_reservasi . '.');
    }

    public function show(Reservasi $reservasi)
    {
        $this->pastikanPemilik($reservasi);
        $reservasi->load('slot.blok');

        return view('reservasi.show', compact('reservasi'));
    }

    public function edit(Reservasi $reservasi)
    {
        $this->pastikanPemilik($reservasi);
        $reservasi->load('slot.blok');

        return view('reservasi.edit', [
            'reservasi'    => $reservasi,
            'daftarStatus' => Reservasi::STATUS,
        ]);
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $this->pastikanPemilik($reservasi);

        $data = $request->validate($this->aturanUmum() + [
            'status'      => ['required', Rule::in(Reservasi::STATUS)],
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], self::PESAN, self::ATRIBUT);

        if ($request->hasFile('bukti_bayar')) {
            if ($reservasi->bukti_bayar) {
                Storage::disk('public')->delete($reservasi->bukti_bayar);
            }
            $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        } else {
            unset($data['bukti_bayar']); 
        }

        $data['biaya_reservasi'] = $data['durasi_jam'] * Reservasi::TARIF_PER_JAM;

        $reservasi->update($data);
        $this->selaraskanSlot($reservasi);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function destroy(Reservasi $reservasi)
    {
        $this->pastikanPemilik($reservasi);
        if ($reservasi->bukti_bayar) {
            Storage::disk('public')->delete($reservasi->bukti_bayar);
        }

        $reservasi->status = 'dibatalkan';
        $this->selaraskanSlot($reservasi);
        $reservasi->delete();

        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dihapus.');
    }

    private function buatKode(): string
    {
        do {
            $kode = 'RSV-' . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Reservasi::where('kode_reservasi', $kode)->exists());

        return $kode;
    }

    private function selaraskanSlot(Reservasi $reservasi): void
    {
        $slot = $reservasi->slot;
        if (! $slot) {
            return;
        }
        if ($reservasi->status === 'aktif' && $slot->status === 'tersedia') {
            $slot->update(['status' => 'dipesan']);
        } elseif ($reservasi->status !== 'aktif' && $slot->status === 'dipesan') {
            $slot->update(['status' => 'tersedia']);
        }
    }
}
