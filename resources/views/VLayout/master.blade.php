<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIGE')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        nav {
            background-color: #007bff;
            padding: 10px;
        }
        nav a, nav button {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            border: none;
            background: none;
            cursor: pointer;
        }
        nav a:hover, nav button:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    {{-- Navbar global --}}
    @include('VLayout.navbar')

    <div class="container mt-4">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
