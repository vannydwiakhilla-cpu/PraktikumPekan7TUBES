@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="card" style="max-width: 440px; margin: 0 auto;">
    <h2>Register</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label for="name">Nama</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">

        <button type="submit" class="btn btn-block">Register</button>
    </form>

    <p class="hint" style="text-align: center; margin-top: 14px;">
        Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;">Login</a>
    </p>
</div>
@endsection
