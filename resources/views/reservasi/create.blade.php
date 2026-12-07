@extends('layouts.app')

@section('title', 'Reservasi Baru')

@section('content')
@php
    $tarif = \App\Models\Reservasi::TARIF_PER_JAM;
    $tarifTeks = 'Rp ' . number_format($tarif, 0, ',', '.');
    $dataSlot = $slotTersedia->map(fn ($s) => [
        'id'    => $s->id,
        'blok'  => $s->blok_parkir_id,
        'no'    => (int) preg_replace('/\D+/', '', $s->kode_slot),
        'label' => $s->blok->nama_blok . ' - Nomor ' . (int) preg_replace('/\D+/', '', $s->kode_slot) . ' (' . $s->blok->lokasi . ')',
    ])->values();
    $daftarBlok = $slotTersedia->pluck('blok')->unique('id')->sortBy('nama_blok')->values();
    $durasiLama = (int) old('durasi_jam', 1);
@endphp

<h1 class="page-title">Reservasi Slot</h1>

@if ($errors->any())
    <div class="alert alert-danger">Data belum valid. Periksa pesan galat di bawah masing-masing kolom.</div>
@endif
@if ($slotTersedia->isEmpty())
    <div class="alert alert-danger">Saat ini tidak ada slot parkir yang tersedia.</div>
@endif

<form action="{{ route('reservasi.store') }}" method="POST" enctype="multipart/form-data" id="formReservasi">
    @csrf
    <input type="hidden" name="durasi_jam" id="durasi_jam" value="{{ $durasiLama }}">

    <div class="rsv-grid">
        <section class="panel">
            <h3 class="panel-title">Booking Details</h3>

            <div class="field-head">
                <label for="waktu_masuk">
                    <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    Waktu &amp; Tanggal Kedatangan
                </label>
                <span class="tag">Bisa pilih tanggal &amp; jam</span>
            </div>
            <div class="dt-row">
                <input type="datetime-local" id="waktu_masuk" name="waktu_masuk" value="{{ old('waktu_masuk') }}" class="@error('waktu_masuk') is-invalid @enderror">
                <button type="button" class="btn btn-picker" id="btnPilihWaktu">
                    <svg class="ic" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>Pilih Waktu
                </button>
            </div>
            @error('waktu_masuk') <div class="field-error">{{ $message }}</div> @enderror

            <div class="chip-label">Pilihan Cepat:</div>
            <div class="chips" id="chipWaktu">
                <button type="button" class="chip" data-menit="0"><svg class="ic" style="width:12px;height:12px;color:#fbbf24" viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/></svg>Sekarang</button>
                <button type="button" class="chip" data-menit="15">+15 Menit</button>
                <button type="button" class="chip" data-menit="30">+30 Menit</button>
                <button type="button" class="chip" data-menit="60">+1 Jam</button>
                <button type="button" class="chip" data-menit="120">+2 Jam</button>
                <button type="button" class="chip" data-besok="1">Besok 09:00</button>
            </div>

            <div class="field-head" style="margin-top:24px;">
                <label>Durasi Reservasi</label>
            </div>
            <div class="durasi-grid">
                <div class="unit-box"><input type="number" id="in_jam" min="0" max="24" value="{{ $durasiLama }}"><span>Jam</span></div>
                <div class="unit-box"><input type="number" id="in_menit" min="0" max="59" value="0"><span>Menit</span></div>
            </div>
            @error('durasi_jam') <div class="field-error">{{ $message }}</div> @enderror
            <div class="chips" id="chipDurasi" style="margin-top:12px;">
                <button type="button" class="chip" data-total="30">30 Menit</button>
                <button type="button" class="chip" data-total="60">1 Jam</button>
                <button type="button" class="chip" data-total="120">2 Jam</button>
                <button type="button" class="chip" data-total="300">5 Jam</button>
                <button type="button" class="chip" data-total="1440">1 Hari</button>
            </div>

            <hr class="sep">

            <div class="sel-grid">
                <div>
                    <label for="tipe_parkir">Tipe Parkir</label>
                    <select id="tipe_parkir">
                        <option>Reguler - {{ $tarifTeks }}/jam</option>
                    </select>
                </div>
                <div>
                    <label for="filterLantai">Pilih Lantai</label>
                    <select id="filterLantai">
                        <option value="">Semua Lantai</option>
                        @foreach ($daftarBlok as $b)
                            <option value="{{ $b->id }}">{{ $b->lokasi }} ({{ $b->nama_blok }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filterRentang">Rentang Nomor</label>
                    <select id="filterRentang">
                        <option value="">Semua Nomor</option>
                        <option value="1-5">1 - 5</option>
                        <option value="6-10">6 - 10</option>
                        <option value="11-15">11 - 15</option>
                        <option value="16-20">16 - 20</option>
                    </select>
                </div>
                <div>
                    <label for="slot_parkir_id">Pilih Slot Parkir <span class="req">*</span></label>
                    <select id="slot_parkir_id" name="slot_parkir_id" class="@error('slot_parkir_id') is-invalid @enderror" data-old="{{ old('slot_parkir_id') }}"></select>
                </div>
            </div>
            <div class="hint" id="infoSlot"></div>
            @error('slot_parkir_id') <div class="field-error">{{ $message }}</div> @enderror

            <hr class="sep">

            <div class="two-col">
                <div>
                    <label for="nama_pemesan">Nama Pengemudi</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', Auth::user()->name) }}" placeholder="Nama lengkap pengemudi" class="@error('nama_pemesan') is-invalid @enderror">
                    @error('nama_pemesan') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="no_hp">Nomor HP (WhatsApp)</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx (WhatsApp)" class="@error('no_hp') is-invalid @enderror">
                    @error('no_hp') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <label for="plat_nomor">Plat Nomor Kendaraan</label>
            <input type="text" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor') }}" placeholder="CONTOH: B 1234 ABC" style="text-transform:uppercase;" class="@error('plat_nomor') is-invalid @enderror">
            @error('plat_nomor') <div class="field-error">{{ $message }}</div> @enderror

            <label>Jenis Kendaraan</label>
            <span class="veh-btn">
                <svg class="ic" viewBox="0 0 24 24"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>Mobil
            </span>
        </section>

        <aside class="panel summary">
            <h3 class="panel-title">Payment Summary</h3>
            <p class="summary-note">Pembayaran tagihan parkir dilakukan di muka sesuai dengan durasi yang dipilih. Apabila waktu aktual parkir melebihi durasi reservasi, selisih biaya dapat diselesaikan pada saat proses check-out.</p>

            <div class="sum-row"><span>Tarif Dasar (Reguler)</span><strong>{{ $tarifTeks }}/jam</strong></div>
            <div class="sum-row"><span>Durasi Dipilih</span><strong id="sumDurasi">1 Jam</strong></div>

            <div class="sum-total"><span>Total Bayar</span><strong id="sumTotal">{{ $tarifTeks }}</strong></div>

            <div class="sum-spacer"></div>

            <label for="bukti_bayar">Bukti Pembayaran <span class="req">*</span></label>
            {{-- Nama input (bukti_bayar) harus sama dengan $request->file('bukti_bayar') di controller --}}
            <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" class="@error('bukti_bayar') is-invalid @enderror">
            <div class="hint">jpg, jpeg, png, atau pdf (maks. 2 MB)</div>
            @error('bukti_bayar') <div class="field-error">{{ $message }}</div> @enderror

            <button type="submit" class="btn btn-block btn-pay" @disabled($slotTersedia->isEmpty())>Bayar Sekarang</button>
            <a href="{{ route('reservasi.index') }}" class="btn-link">Batal</a>
        </aside>
    </div>
</form>

<script>
(function () {
    const TARIF = {{ $tarif }};
    const SLOT = @json($dataSlot);
    const $ = (id) => document.getElementById(id);
    const pad = (n) => String(n).padStart(2, '0');
    const fmtLocal = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
    const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');

    const waktu = $('waktu_masuk');
    const tandaiWaktu = (aktif) => document.querySelectorAll('#chipWaktu .chip').forEach((c) => c.classList.toggle('on', c === aktif));
    $('btnPilihWaktu').addEventListener('click', () => { try { waktu.showPicker(); } catch (e) { waktu.focus(); } });
    document.querySelectorAll('#chipWaktu .chip').forEach((b) => b.addEventListener('click', () => {
        const d = new Date();
        if (b.dataset.besok) { d.setDate(d.getDate() + 1); d.setHours(9, 0, 0, 0); }
        else { d.setMinutes(d.getMinutes() + Number(b.dataset.menit)); }
        waktu.value = fmtLocal(d);
        tandaiWaktu(b);
    }));
    waktu.addEventListener('input', () => tandaiWaktu(null));
    if (!waktu.value) { waktu.value = fmtLocal(new Date()); }

    const inJam = $('in_jam'), inMenit = $('in_menit'), hidden = $('durasi_jam');
    function hitung() {
        let jam = Math.max(0, parseInt(inJam.value, 10) || 0);
        let menit = Math.max(0, parseInt(inMenit.value, 10) || 0);
        let total = Math.min(jam * 60 + menit, 24 * 60);
        const tagih = Math.max(1, Math.ceil(total / 60));
        hidden.value = tagih;

        const j = Math.floor(total / 60), m = total % 60;
        let teks = (j ? j + ' Jam' : '') + (j && m ? ' ' : '') + (m ? m + ' Menit' : '');
        if (!teks) teks = '0 Menit';
        if (tagih * 60 !== total) teks += ` (ditagih ${tagih} Jam)`;
        $('sumDurasi').textContent = teks;
        $('sumTotal').textContent = rupiah(tagih * TARIF);
        document.querySelectorAll('#chipDurasi .chip').forEach((c) => c.classList.toggle('on', Number(c.dataset.total) === total));
    }
    document.querySelectorAll('#chipDurasi .chip').forEach((b) => b.addEventListener('click', () => {
        const t = Number(b.dataset.total);
        inJam.value = Math.floor(t / 60); inMenit.value = t % 60; hitung();
    }));
    inJam.addEventListener('input', hitung);
    inMenit.addEventListener('input', hitung);
    hitung();

    const selSlot = $('slot_parkir_id'), selLantai = $('filterLantai'), selRentang = $('filterRentang');
    function renderSlot() {
        const lantai = selLantai.value;
        const [min, max] = selRentang.value ? selRentang.value.split('-').map(Number) : [0, 9999];
        const dipilih = selSlot.value || selSlot.dataset.old;
        const hasil = SLOT.filter((s) => (!lantai || String(s.blok) === lantai) && s.no >= min && s.no <= max);
        selSlot.innerHTML = '<option value="">-- Pilih Slot --</option>' +
            hasil.map((s) => `<option value="${s.id}" ${String(s.id) === String(dipilih) ? 'selected' : ''}>${s.label}</option>`).join('');
        $('infoSlot').textContent = hasil.length + ' slot tersedia';
    }
    selLantai.addEventListener('change', renderSlot);
    selRentang.addEventListener('change', renderSlot);
    renderSlot();
})();
</script>
@endsection
