@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="card" style="max-width: 560px;">
    <h2>Profil Pengguna</h2>
    <div class="row"><span>Nama</span><strong>{{ Auth::user()->name }}</strong></div>
    <div class="row"><span>Email</span><strong>{{ Auth::user()->email }}</strong></div>
    <div class="row">
        <span>Akun dibuat</span>
        <strong>{{ Auth::user()->created_at->format('d/m/Y H:i') }} ({{ Auth::user()->created_at->diffForHumans() }})</strong>
    </div>
</div>
@endsection
