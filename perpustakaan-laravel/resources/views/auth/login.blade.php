@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Login</h2>
    <p>Masuk ke Perpustakaan Digital.</p>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Login
        </button>
    </form>

    <p style="margin-top: 15px;">
        Belum punya akun?
        <a href="{{ route('register') }}">Register di sini</a>
    </p>
</div>
@endsection
