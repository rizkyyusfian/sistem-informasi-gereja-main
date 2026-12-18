<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Gereja Katolik</title>
    <link rel="stylesheet" href="{{ asset('css/paroki.css') }}">
    @laravelPWA
</head>
<body>
<header>
    <a class="brand" href="{{ url('/') }}"><img src="/logo/demo.svg" alt="" width="40" height="40">Portal Paroki</a>
    <nav aria-label="Navigasi utama">
        <a href="{{ url('daftargereja') }}">Pendaftaran Gereja</a>
        @auth
            @if (auth()->user()->role === 'tenant')
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button>Keluar ({{ auth()->user()->name }})</button>
                </form>
            @else
                <a class="action" href="{{ url('/dashboards') }}">Dasbor</a>
            @endif
        @else
            @if (Route::has('register'))
                <a href="{{ route('register') }}">Buat akun</a>
            @endif
            <a class="action" href="{{ route('login') }}">Masuk</a>
        @endauth
    </nav>
</header>
<main>@yield('content')</main>
<footer>Sistem Informasi Gereja Katolik · Simulasi lokal</footer>
</body>
</html>
