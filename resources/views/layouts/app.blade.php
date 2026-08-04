<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="/">Campus Events</a>
            <div class="d-flex align-items-center">
                <a class="nav-link text-white px-2" href="/">Home</a>
                <a class="nav-link text-white px-2" href="/events">Events</a>
                <a class="nav-link text-white px-2" href="{{ route('dashboard') }}">Dashboard</a>
                <span class="text-white px-2">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Log Out</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        @if (isset($header))
            <h2 class="mb-4">{{ $header }}</h2>
        @endif
        {{ $slot }}
    </main>
</body>
</html>