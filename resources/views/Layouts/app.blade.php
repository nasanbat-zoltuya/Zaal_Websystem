<!DOCTYPE html>
<html>
<head>
    <title>Sports Hall Booking</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body style="background:#f3f6fb;">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-calendar-check me-2 text-primary"></i>
            Sports Hall Booking
        </a>

        <ul class="navbar-nav mx-auto">
            <li class="nav-item">
                <a class="nav-link" href="/">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/schedule">Schedule</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/book">Book Hall</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/admin">Admin</a>
            </li>
        </ul>

        <a href="/login" class="btn btn-primary">Login</a>

    </div>
</nav>

<div class="container py-5">
    @yield('content')
</div>

<footer class="text-center py-4 bg-white border-top">
    © 2026 Sports Hall Booking System
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showTab(tabId, el) {

    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('d-none');
    });

    document.getElementById(tabId).classList.remove('d-none');

    document.querySelectorAll('.nav-link').forEach(btn => {
        btn.classList.remove('active');
    });

    el.classList.add('active');
}
</script>

@stack('scripts')

</body>
</html>