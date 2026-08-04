<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Campus Events')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main { flex: 1; }
        .card { box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; }
        footer {
            background-color: #212529;
            color: #ccc;
            padding: 15px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="/">Campus Events</a>
            <div class="d-flex">
                <a class="nav-link text-white px-2" href="/">Home</a>
                <a class="nav-link text-white px-2" href="/events">Events</a>
                @auth
                    <a class="nav-link text-white px-2" href="/dashboard">Dashboard</a>
                @else
                    <a class="nav-link text-white px-2" href="/login">Login</a>
                    <a class="nav-link text-white px-2" href="/register">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">
        @yield('content')
    </main>

    <footer>
        <p class="mb-0">&copy; 2026 Laiba Gul | Campus Event Management System</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>