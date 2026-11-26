<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Laravel 12</title>
    <!-- CDN Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar Utama -->
    @include('layouts.navbar')

    <!-- Konten Halaman Utama -->
    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-info text-center py-2 mt-auto">
        <small class="text-dark fw-medium">Copyright S1TRM</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
