
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin') | Rental PS</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="admin-body">

    <!-- Navbar Admin -->
    <nav class="navbar navbar-dark nav-rental">
        <div class="container-fluid">

            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                🎮 RENTAL PS
                <span class="badge text-bg-warning">ADMIN</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <span class="text-white">
                    {{ auth()->user()->name }}
                </span>

                <a class="btn btn-sm btn-outline-light" href="{{ route('home') }}">
                    Lihat Website
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <!-- Kontainer Utama -->
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar Admin -->
            <aside class="col-md-2 admin-sidebar p-3">

                <div class="text-uppercase small text-white-50 mb-2">
                    Menu Utama
                </div>

                <a href="{{ route('admin.dashboard') }}">
                    ▦ Dashboard
                </a>

                <a href="{{ route('admin.konsol.index') }}">
                    🎮 Data Konsol
                </a>

                <a href="{{ route('admin.pelanggan.index') }}">
                    👥 Data Pelanggan
                </a>

                <a href="{{ route('admin.transaksi.index') }}">
                    🧾 Transaksi Sewa
                </a>

                <hr class="border-secondary">

                <a href="{{ route('profile.edit') }}">
                    ⚙ Profil Saya
                </a>

                <a href="{{ route('home') }}">
                    ← Halaman Pengunjung
                </a>

            </aside>

            <!-- Konten Halaman Admin -->
            <main class="col-md-10 p-4">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>
    </div>

    <!-- JavaScript Bootstrap -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
