<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    public const STATUS = ['aktif', 'selesai', 'dibatalkan'];
    public const TARIF_PER_JAM = 2000;

    protected $table = 'reservasi';
    protected $fillable = [
        'kode_reservasi', 'slot_parkir_id', 'user_id', 'nama_pemesan', 'no_hp',
        'plat_nomor', 'waktu_masuk', 'durasi_jam', 'biaya_reservasi', 'status', 'bukti_bayar',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
    ];

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti_bayar ? asset('storage/' . $this->bukti_bayar) : null;
    }

    public function getBuktiAdalahPdfAttribute(): bool
    {
        return $this->bukti_bayar && strtolower(pathinfo($this->bukti_bayar, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function slot()
    {
        return $this->belongsTo(SlotParkir::class, 'slot_parkir_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function denda()
    {
        return $this->hasMany(Denda::class, 'reservasi_id');
    }
}
