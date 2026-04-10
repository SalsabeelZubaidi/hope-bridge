<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HopeBridge - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .navbar-brand {
            font-weight: 700;
            color: #0d3b66 !important;
        }
        .btn-primary {
            background-color: #0d3b66;
            border-color: #0d3b66;
        }
        .btn-primary:hover {
            background-color: #082d50;
            border-color: #082d50;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <span class="me-2 text-primary">💧</span> HopeBridge
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navItems">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navItems">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('cases.index') }}">Cases</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    @auth
                        @if(auth()->user()->role === 'requester')
                            <a href="{{ route('requester.cases.create') }}" class="btn btn-primary me-2">Apply for Help</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary me-2">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-primary" type="submit">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-dark me-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Donate Now</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-5">
        @yield('content')
    </main>

    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3"><span class="me-2">💧</span> HopeBridge</h5>
                    <p class="text-secondary">Connecting compassionate donors with verified families in real need.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled text-secondary">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Home</a></li>
                        <li><a href="{{ route('cases.index') }}" class="text-decoration-none text-secondary">Cases</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Get Involved</h5>
                    <ul class="list-unstyled text-secondary">
                        <li><a href="{{ route('register') }}" class="text-decoration-none text-secondary">Donate Money</a></li>
                        <li><a href="{{ route('register') }}" class="text-decoration-none text-secondary">Apply for Help</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
