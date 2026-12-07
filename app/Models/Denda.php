<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';

    protected $fillable = ['reservasi_id', 'jumlah_denda', 'alasan', 'status_bayar', 'tanggal_denda'];

    protected $casts = [
        'tanggal_denda' => 'date',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }
}
