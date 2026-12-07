@extends('layouts.app')

@section('title', 'Slot Parkir')

@section('content')
<div class="card">
    <h2>Data Slot Parkir (dari database)</h2>
    <p>Total slot: {{ $slot->count() }} | Tersedia: {{ $slot->where('status', 'tersedia')->count() }}</p>

    <table>
        <tr>
            <th>Kode Slot</th>
            <th>Blok</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Jarak Sensor (cm)</th>
        </tr>
        @foreach ($slot as $s)
            <tr>
                <td>{{ $s->kode_slot }}</td>
                <td>{{ $s->blok->nama_blok }}</td>
                <td>{{ $s->blok->lokasi }}</td>
                <td class="{{ $s->status }}">{{ ucfirst($s->status) }}</td>
                <td>{{ $s->jarak_sensor_cm }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
