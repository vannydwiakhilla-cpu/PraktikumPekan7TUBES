@if ($reservasi->bukti_bayar)
    @if ($reservasi->bukti_adalah_pdf)
        @if (($ukuran ?? 'thumb') === 'thumb')
            <a href="{{ $reservasi->bukti_url }}" target="_blank" title="Buka PDF"><div class="thumb-kosong thumb-pdf">PDF</div></a>
        @else
            <p><a href="{{ $reservasi->bukti_url }}" target="_blank" class="btn btn-light btn-sm">Buka PDF</a>
               <a href="{{ $reservasi->bukti_url }}" download class="btn btn-light btn-sm">Unduh PDF</a></p>
        @endif
    @elseif (($ukuran ?? 'thumb') === 'thumb')
        <a href="{{ $reservasi->bukti_url }}" target="_blank">
            <img class="thumb" src="{{ $reservasi->bukti_url }}" alt="Bukti bayar {{ $reservasi->kode_reservasi }}">
        </a>
    @else
        <a href="{{ $reservasi->bukti_url }}" target="_blank">
            <img class="bukti-besar" src="{{ $reservasi->bukti_url }}" alt="Bukti bayar {{ $reservasi->kode_reservasi }}">
        </a>
        <p class="hint">Klik gambar untuk membuka ukuran penuh. <a href="{{ $reservasi->bukti_url }}" download>Unduh file</a></p>
    @endif
@else
    <div class="thumb-kosong">Belum ada</div>
@endif
