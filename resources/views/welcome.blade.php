<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Polbeng</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">Politeknik Negeri Bengkalis</a>
            <div class="d-flex">
                @auth
                    @if (Route::has('dashboard'))
                        <a href="{{ url('/dashboard') }}" class="btn btn-link text-decoration-none text-secondary">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-secondary">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-link text-decoration-none text-secondary">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row shadow-lg rounded overflow-hidden">
            <div class="col-md-6 bg-primary text-white d-flex flex-column justify-content-center p-5">
                <h1 class="display-4 fw-bold">WELCOME</h1>
                <p class="fs-4">Politeknik Negeri Bengkalis <br> Institusi Pendidikan Tinggi Vokasi Negeri</p>
                <p class="fs-6">Competence for Competition</p>
            </div>
            <div class="col-md-6 d-none d-md-block">
                <img src="{{ asset('images/gedung-polbeng.jpeg') }}" class="w-100 h-100" style="object-fit: cover;">
            </div>
        </div>
    </div>
</body>
</html>