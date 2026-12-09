
@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-icon">P</div>
        <h1>Login Admin</h1>
        <p>Masuk untuk mengelola data guru PPLG.</p>

        @if($errors->any())
            <div class="alert danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label>Email Admin</label>
            <input type="email" name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Masukkan password" required>

            <button type="submit" class="btn primary full">
                Masuk Sekarang
            </button>
        </form>

        <a href="{{ route('home') }}" class="back-link">
            ← Kembali ke halaman pengunjung
        </a>
    </div>
</div>
@endsection
