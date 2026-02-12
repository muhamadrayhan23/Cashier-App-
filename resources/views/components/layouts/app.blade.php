<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #111b21; /* Warna gelap utama seperti tema WhatsApp */
            color: #d1d7db; /* Warna teks terang */
        }

        .sidebar {
            width: 250px;
            background-color: #202c33; /* Warna sidebar gelap */
            min-height: 100vh;
            padding: 1rem;
            border-right: 1px solid #313d45;
        }

        .sidebar a {
            text-decoration: none;
            color: #d1d7db;
        }

        .sidebar a.active,
        .sidebar a:hover {
            font-weight: bold;
            color: #00a884; /* Warna hijau untuk hover dan active */
        }

        .sidebar .nav-item {
            margin-bottom: 1rem;
        }

        .dropdown-menu {
            background-color: #202c33; /* Warna dropdown sama seperti sidebar */
            border: 1px solid #313d45;
        }

        .dropdown-item {
            color: #d1d7db;
        }

        .dropdown-item:hover {
            background-color: #2a3942;
        }

        .dropdown-item-text {
            color: #8696a0; /* Warna teks tambahan */
        }

        .dropdown-divider {
            border-color: #313d45;
        }

        .btn-secondary {
            background-color: #2a3942; /* Warna tombol dropdown */
            border: none;
            color: #d1d7db;
        }

        .btn-secondary:hover {
            background-color: #3c4f58;
        }

        .btn-danger {
            background-color: #f45d48;
            border: none;
        }

        .btn-danger:hover {
            background-color: #f13b2a;
        }
    </style>
</head>

<body>
    <div id="app" class="d-flex">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <h4 class="mb-4" style="font-family: 'Pricedown', serif;">{{ config('app.name', 'Laravel') }}</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>
                @if (Auth::user()->peran == 'admin')
                    <li class="nav-item">
                        <a href="{{ route('user') }}" class="nav-link {{ request()->routeIs('user') ? 'active' : '' }}">
                            Pengguna
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('produk') }}" class="nav-link {{ request()->routeIs('produk') ? 'active' : '' }}">
                            Produk
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('transaksi') }}" class="nav-link {{ request()->routeIs('transaksi') ? 'active' : '' }}">
                        Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan') }}" class="nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}">
                        Laporan
                    </a>
                </li>
            </ul>
            <!-- Logout -->
            <div class="dropdown mt-auto">
                <button class="btn btn-secondary dropdown-toggle w-100" type="button" id="logoutDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    Logout as {{ Auth::user()->peran }}
                </button>
                <ul class="dropdown-menu w-100" aria-labelledby="logoutDropdown">
                    <li>
                        <span class="dropdown-item-text">Anda menggunakan aplikasi sebagai: <strong>{{ Auth::user()->peran }}</strong></span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow-1 p-4">
            {{ $slot }}
        </main>
    </div>
</body>

</html>
