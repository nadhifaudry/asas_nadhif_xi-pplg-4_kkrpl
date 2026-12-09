<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | PPLG SMKN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('home') }}" class="brand">
        <span class="brand-icon">P</span>
        <span>PPLG <small>SMKN 4 TASIKMALAYA</small></span>
    </a>

    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('guru.public') }}">Data Guru</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('login') }}" class="nav-login">Login Admin</a>
       @if(session('admin'))
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">
            Logout
        </button>
    </form>
@endif
    </nav>
</header>

@if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert danger">{{ session('error') }}</div>
@endif

<main>
    @yield('content')
</main>

<footer>
    <p>© {{ date('Y') }} PPLG SMK Negeri 4 Tasikmalaya</p>
</footer>

</body>
</html>
