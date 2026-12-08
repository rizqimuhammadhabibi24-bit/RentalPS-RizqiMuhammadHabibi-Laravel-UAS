<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rental PS') | Sistem Informasi Rental PlayStation</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark nav-rental">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🎮 RENTAL<span class="text-warning">PS</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('katalog') }}">Katalog</a></li>
            @auth
                @if(Auth::user()->role === 'user')
                    <li class="nav-item"><a class="nav-link" href="{{ route('history') }}">Riwayat Sewa</a></li>
                @endif
            @endauth
        </ul>

        <div class="d-flex gap-2 align-items-center">
            @auth
                @if(Auth::user()->isAdmin())
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @else
                    <a class="btn btn-sm btn-outline-light" href="{{ route('cart.index') }}">Keranjang ({{ count(session('cart', [])) }})</a>
                @endif
                <a class="btn btn-sm btn-outline-light" href="{{ route('profile.edit') }}">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            @endauth

            @guest
                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                <a class="btn btn-sm btn-warning" href="{{ route('register') }}">Daftar</a>
            @endguest
        </div>
    </div>
    </div>
    </nav>

    <main class="py-4">
    <div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
    </div>
    </main>

    <footer class="footer-rental py-4 mt-5">
    <div class="container text-center text-white-50">
    <strong class="text-white">Sistem Informasi Rental PS</strong><br>
    <small>Rizqi Muhammad Habibi | 2026</small>
    </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    @stack('scripts')
    </body>
    </html>
