@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
<div class="card">
    <h2>Detail Reservasi {{ $reservasi->kode_reservasi }}</h2>

    <div class="form-grid">
        <div>
            <div class="row"><span>Kode Reservasi</span><strong>{{ $reservasi->kode_reservasi }}</strong></div>
            <div class="row"><span>Nama Pemesan</span><strong>{{ $reservasi->nama_pemesan }}</strong></div>
            <div class="row"><span>Nomor HP</span><strong>{{ $reservasi->no_hp }}</strong></div>
            <div class="row"><span>Plat Nomor</span><strong>{{ $reservasi->plat_nomor }}</strong></div>
            <div class="row"><span>Slot Parkir</span><strong>{{ $reservasi->slot->kode_slot ?? '-' }} ({{ $reservasi->slot->blok->nama_blok ?? '-' }}, {{ $reservasi->slot->blok->lokasi ?? '-' }})</strong></div>
            <div class="row"><span>Waktu Masuk</span><strong>{{ $reservasi->waktu_masuk->format('d/m/Y H:i') }}</strong></div>
            <div class="row"><span>Durasi</span><strong>{{ $reservasi->durasi_jam }} jam</strong></div>
            <div class="row"><span>Biaya</span><strong>Rp {{ number_format($reservasi->biaya_reservasi, 0, ',', '.') }}</strong></div>
            <div class="row"><span>Status</span><span class="badge badge-{{ $reservasi->status }}">{{ ucfirst($reservasi->status) }}</span></div>
        </div>

        <div>
            <h3 style="margin-top:0;">Bukti Pembayaran</h3>
            @include('reservasi._bukti', ['reservasi' => $reservasi, 'ukuran' => 'besar'])
        </div>
    </div>

    <div class="aksi" style="margin-top:22px;">
        <a href="{{ route('reservasi.edit', $reservasi) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('reservasi.destroy', $reservasi) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus reservasi ini beserta file bukti bayarnya?')">Hapus</button>
        </form>
        <a href="{{ route('reservasi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
