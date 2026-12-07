<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlokParkir extends Model
{
    protected $table = 'blok_parkir';

    protected $fillable = ['nama_blok', 'lokasi', 'kapasitas'];

    public function slot()
    {
        return $this->hasMany(SlotParkir::class, 'blok_parkir_id');
    }
}
