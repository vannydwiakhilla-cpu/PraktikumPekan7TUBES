@extends('layouts.app')

@section('title', 'Edit Reservasi')

@section('content')
<div class="card">
    <h2>Edit Reservasi {{ $reservasi->kode_reservasi }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">Data belum valid. Periksa pesan galat di bawah masing-masing kolom.</div>
    @endif

    <form action="{{ route('reservasi.update', $reservasi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 

        <div class="form-grid">
            <div>
                <label>Slot Parkir</label>
                <input type="text" value="{{ $reservasi->slot->kode_slot ?? '-' }} - {{ $reservasi->slot->blok->nama_blok ?? '' }}" disabled>
                <small class="hint">Slot tidak dapat diubah. Batalkan reservasi lalu buat baru bila ingin pindah slot.</small>

                <label for="nama_pemesan">Nama Pemesan</label>
                <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', $reservasi->nama_pemesan) }}" class="@error('nama_pemesan') is-invalid @enderror">
                @error('nama_pemesan') <div class="field-error">{{ $message }}</div> @enderror

                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $reservasi->no_hp) }}" class="@error('no_hp') is-invalid @enderror">
                @error('no_hp') <div class="field-error">{{ $message }}</div> @enderror

                <label for="plat_nomor">Plat Nomor</label>
                <input type="text" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor', $reservasi->plat_nomor) }}" class="@error('plat_nomor') is-invalid @enderror">
                @error('plat_nomor') <div class="field-error">{{ $message }}</div> @enderror

                <label for="waktu_masuk">Waktu Masuk</label>
                <input type="datetime-local" id="waktu_masuk" name="waktu_masuk" value="{{ old('waktu_masuk', $reservasi->waktu_masuk->format('Y-m-d\TH:i')) }}" class="@error('waktu_masuk') is-invalid @enderror">
                @error('waktu_masuk') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="durasi_jam">Durasi (jam)</label>
                <input type="number" id="durasi_jam" name="durasi_jam" value="{{ old('durasi_jam', $reservasi->durasi_jam) }}" min="1" max="24" class="@error('durasi_jam') is-invalid @enderror">
                @error('durasi_jam') <div class="field-error">{{ $message }}</div> @enderror

                <label for="status">Status Reservasi</label>
                <select id="status" name="status" class="@error('status') is-invalid @enderror">
                    @foreach ($daftarStatus as $st)
                        <option value="{{ $st }}" @selected(old('status', $reservasi->status) === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="field-error">{{ $message }}</div> @enderror

                <label>Bukti Pembayaran Saat Ini</label>
                @include('reservasi._bukti', ['reservasi' => $reservasi, 'ukuran' => 'besar'])

                <label for="bukti_bayar">Ganti Bukti Pembayaran (jpg, jpeg, png, pdf - maks. 2 MB)</label>
                <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" class="@error('bukti_bayar') is-invalid @enderror">
                <small class="hint">Kosongkan jika tidak ingin mengganti. File lama otomatis dihapus dari storage bila diganti.</small>
                @error('bukti_bayar') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="aksi" style="margin-top:22px;">
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('reservasi.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
