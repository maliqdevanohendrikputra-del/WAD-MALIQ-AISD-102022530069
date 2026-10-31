<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modul C - Data Mahasiswa')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')

</body>
</html>