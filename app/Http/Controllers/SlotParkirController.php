<?php

namespace App\Http\Controllers;

use App\Models\SlotParkir;

class SlotParkirController extends Controller
{
    public function index()
    {
        $slot = SlotParkir::with('blok')->orderBy('kode_slot')->get();

        return view('slot-parkir', ['slot' => $slot]);
    }
}
