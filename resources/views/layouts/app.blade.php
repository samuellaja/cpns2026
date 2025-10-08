<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPNS 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa; /* abu terang */
            color: #212529;
        }

        .navbar {
            background-color: #0d6efd !important; /* biru utama */
        }

        .navbar-brand {
            color: #fff !important;
            text-decoration: none;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">CPNS 2026</a>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container">
        @yield('content')
    </div>
@stack('scripts')

</body>
</html>
