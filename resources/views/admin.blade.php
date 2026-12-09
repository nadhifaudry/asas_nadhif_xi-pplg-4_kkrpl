@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="section page-section">
    <span class="eyebrow">ADMIN PANEL</span>
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, {{ session('admin.nama') }}.</p>

    <div class="stats">
        <div class="stat-card">
            <h2>{{ $jumlahGuru }}</h2>
            <p>Total Guru</p>
        </div>
        <div class="stat-card">
            <h2>{{ $jumlahMapel }}</h2>
            <p>Total Mata Pelajaran</p>
        </div>
    </div>

    <div class="card-grid">
        <a href="{{ route('admin.guru.index') }}" class="info-card">
            <div class="info-icon">01</div>
            <h3>Kelola Data Guru</h3>
            <p>Tambah, edit, dan hapus data guru.</p>
        </a>
    </div>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn danger-btn" type="submit">Logout</button>
    </form>
</section>
@endsection
