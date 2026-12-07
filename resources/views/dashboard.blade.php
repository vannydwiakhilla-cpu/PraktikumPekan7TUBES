@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>. Anda berhasil login.</p>
</div>

<div class="grid">
    <div class="stat"><small>Total Slot</small><strong>{{ $totalSlot }}</strong></div>
    <div class="stat"><small>Tersedia</small><strong class="tersedia">{{ $slotTersedia }}</strong></div>
    <div class="stat"><small>Terisi</small><strong class="terisi">{{ $slotTerisi }}</strong></div>
    <div class="stat"><small>Dipesan</small><strong class="dipesan">{{ $slotDipesan }}</strong></div>
    <div class="stat"><small>Reservasi Aktif</small><strong>{{ $reservasiAktif }}</strong></div>
    <div class="stat"><small>Data Denda</small><strong>{{ $totalDenda }}</strong></div>
</div>

<div class="aksi">
    <a href="{{ route('slot-parkir') }}" class="btn btn-light">Lihat Data Slot Parkir</a>
    <a href="{{ route('reservasi.index') }}" class="btn">Reservasi Saya</a>
</div>
@endsection
