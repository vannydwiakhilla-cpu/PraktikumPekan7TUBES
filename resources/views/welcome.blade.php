@extends('layouts.app')

@section('title', 'Beranda')

@section('hero')
<section class="hero">
    <div>
        <h1>Parkir Tanpa Pusing<br>dengan <span>ParkTrack</span></h1>
        <p class="lead">Booking tempat parkir jadi lebih praktis! Bayar reservasi di aplikasi, bayar durasi di lokasi. Cek denda juga bisa dilakukan tanpa login.</p>
        <div class="hero-actions">
            @guest
                <a href="{{ route('register') }}" class="btn-hero solid">Reservasi Sekarang</a>
                <a href="{{ route('login') }}" class="btn-hero outline">Login</a>
            @else
                <a href="{{ route('reservasi.create') }}" class="btn-hero solid">Reservasi Sekarang</a>
                <a href="{{ route('dashboard') }}" class="btn-hero outline">Ke Dashboard</a>
            @endguest
        </div>
    </div>

    <div class="stat-hero">
        <div class="p-logo">P</div>
        <p class="angka">{{ $slotTersedia }}</p>
        <h3>Slot Tersedia</h3>
        <p class="desc">Sistem kami terhubung langsung dengan sensor ultrasonik di setiap blok parkir secara real-time.</p>
    </div>
</section>
@endsection

@section('content')
@endsection
