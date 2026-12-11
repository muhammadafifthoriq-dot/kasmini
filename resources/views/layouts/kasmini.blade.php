
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - KasMini</title>

    <link rel="stylesheet" href="{{ asset('css/kasmini.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="brand">
            <span class="brand-icon">K</span>
            <strong>KasMini</strong>
        </div>

        <nav>
            <a href="{{ route('kasmini.index') }}">Dashboard</a>
            <a href="{{ route('kasmini.create') }}">Tambah Transaksi</a>
            <a href="{{ route('kasmini.laporan') }}">Laporan</a>
            <a href="{{ route('kasmini.riwayat') }}">Riwayat</a>
        </nav>
    </header>

    <main class="container">

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="footer">
        KasMini &copy; {{ date('Y') }} - Aplikasi Keuangan Sederhana
    </footer>

</body>
</html>
