<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotParkir extends Model
{
    protected $table = 'slot_parkir';

    protected $fillable = ['blok_parkir_id', 'kode_slot', 'status', 'jarak_sensor_cm'];

    public function blok()
    {
        return $this->belongsTo(BlokParkir::class, 'blok_parkir_id');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'slot_parkir_id');
    }
}
