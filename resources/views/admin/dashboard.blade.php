@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="section">
    <div class="section-heading">
        <p class="eyebrow">ADMIN PANEL</p>
        <h2>Dashboard Admin</h2>
        <p>Selamat datang di halaman admin PPLG SMKN 4 Tasikmalaya.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h2>{{ $jumlahGuru }}</h2>
            <p>Jumlah Guru</p>
        </div>

        <div class="stat-card">
            <h2>{{ $jumlahMapel }}</h2>
            <p>Jumlah Mata Pelajaran</p>
        </div>
    </div>

    <a href="/admin/guru" class="btn primary">
        Kelola Data Guru
    </a>
</section>
@endsection
