@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
<div class="card">
    <div class="toolbar">
        <h2>Detail Reservasi</h2>
        <a href="{{ route('reservasi.create') }}" class="btn btn-sm">+ Buat Reservasi</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Bukti Bayar</th>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Slot</th>
                    <th>Waktu Masuk</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarReservasi as $r)
                    <tr>
                        {{-- nomor urut tetap berlanjut pada halaman pagination berikutnya --}}
                        <td>{{ $daftarReservasi->firstItem() + $loop->index }}</td>
                        <td>@include('reservasi._bukti', ['reservasi' => $r, 'ukuran' => 'thumb'])</td>
                        <td><strong>{{ $r->kode_reservasi }}</strong></td>
                        <td>{{ $r->nama_pemesan }}<br><span class="hint">{{ $r->plat_nomor }}</span></td>
                        <td>{{ $r->slot->kode_slot ?? '-' }}<br><span class="hint">{{ $r->slot->blok->nama_blok ?? '' }}</span></td>
                        <td>{{ $r->waktu_masuk->format('d/m/Y H:i') }}<br><span class="hint">{{ $r->durasi_jam }} jam</span></td>
                        <td>Rp {{ number_format($r->biaya_reservasi, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('reservasi.show', $r) }}" class="btn btn-light btn-sm">Lihat</a>
                                <a href="{{ route('reservasi.edit', $r) }}" class="btn btn-warning btn-sm">Edit</a>
                                {{-- @method('DELETE') mengubah form POST menjadi request DELETE -> destroy() --}}
                                <form action="{{ route('reservasi.destroy', $r) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus reservasi ini beserta file bukti bayarnya?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:24px;">Belum ada reservasi. Klik "Buat Reservasi" untuk memesan slot parkir.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarReservasi->links('pagination::bootstrap-5') }}

    <p class="hint" style="margin-top:14px;">Total reservasi: {{ $daftarReservasi->total() }}</p>
</div>
@endsection
