<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\Reservasi;
use App\Models\SlotParkir;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalSlot'      => SlotParkir::count(),
            'slotTersedia'   => SlotParkir::where('status', 'tersedia')->count(),
            'slotTerisi'     => SlotParkir::where('status', 'terisi')->count(),
            'slotDipesan'    => SlotParkir::where('status', 'dipesan')->count(),
            'reservasiAktif' => Reservasi::where('status', 'aktif')->count(),
            'totalDenda'     => Denda::count(),
        ]);
    }
}
