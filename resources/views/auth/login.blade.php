@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card" style="max-width: 440px; margin: 0 auto;">
    <h2>Login</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <label class="check" style="margin-top: 12px;"><input type="checkbox" name="remember" value="1"> Remember Me</label>

        <button type="submit" class="btn btn-block">Login</button>
    </form>

    <p class="hint" style="text-align: center; margin-top: 14px;">
        Belum punya akun? <a href="{{ route('register') }}" style="color:var(--primary);font-weight:700;">Register</a>
    </p>
</div>
@endsection
