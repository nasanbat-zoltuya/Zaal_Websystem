<!DOCTYPE html>
<html lang="en">
<head>
    <title>М.Заал — Спортын Заал Захиалга</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="home-bg">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4">
    <div class="container-fluid">

        <a class="navbar-brand" href="/">
            <span class="brand-icon"><i class="bi bi-lightning-charge-fill"></i></span>
            <span class="brand-text">М.Заал</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list fs-4 text-white"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-1">

                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ request()->is('/') ? 'active' : '' }}" href="/">
                        <i class="bi bi-house me-1"></i> Нүүр
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ request()->is('schedule') ? 'active' : '' }}" href="/schedule">
                        <i class="bi bi-calendar3 me-1"></i> Хуваарь
                    </a>
                </li>

                @auth
                    @if(auth()->user()->is_admin ?? false)
                        {{-- ADMIN --}}
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom {{ request()->is('admin*') ? 'active' : '' }}" href="/admin">
                                <i class="bi bi-shield-check me-1"></i> Admin
                            </a>
                        </li>
                    @else
                        {{-- ЭНГИЙН ХЭРЭГЛЭГЧ --}}
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom {{ request()->is('book') ? 'active' : '' }}" href="/book">
                                <i class="bi bi-plus-circle me-1"></i> Заал захиалах
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom my-bookings-link {{ request()->is('my-bookings') ? 'active' : '' }}" href="/my-bookings">
                                <i class="bi bi-journal-check me-1"></i> Миний захиалга
                            </a>
                        </li>
                    @endif
                @else
                    {{-- НЭВТРЭЭГҮЙ --}}
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->is('book') ? 'active' : '' }}" href="/book">
                            <i class="bi bi-plus-circle me-1"></i> Заал захиалах
                        </a>
                    </li>
                @endauth

            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-white opacity-75 small me-1">
                        <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                    </span>
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3">Гарах</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-glass btn-sm rounded-pill px-3 me-1">Нэвтрэх</a>
                    <a href="/register" class="btn btn-glow rounded-pill px-3">Бүртгүүлэх</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="container py-5">
        @yield('content')
    </div>
</div>

<!-- FOOTER -->
<footer class="footer-custom">
    <div class="container">
        <div class="row g-4">

            {{-- Байгууллагын мэдээлэл --}}
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon" style="width:32px;height:32px;font-size:14px">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </span>
                    <span class="fw-bold text-white fs-5" style="font-family:'Syne',sans-serif">М.Заал</span>
                </div>
                <p class="text-white-50 small mb-3" style="line-height:1.7">
                    Спортын заал захиалах онлайн систем.<br>
                    Хялбар, хурдан, найдвартай.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="footer-social"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="footer-social"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            {{-- Холбоо барих --}}
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">
                    <i class="bi bi-telephone me-2 text-warning"></i>Холбоо барих
                </h6>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-warning" style="font-size:0.8rem"></i>
                        <a href="tel:+97699000000" class="footer-link">+976 9900-0000</a>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-warning" style="font-size:0.8rem"></i>
                        <a href="tel:+97677000000" class="footer-link">+976 7700-0000</a>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill text-warning" style="font-size:0.8rem"></i>
                        <a href="mailto:info@mzaal.mn" class="footer-link">info@mzaal.mn</a>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-geo-alt-fill text-warning mt-1" style="font-size:0.8rem"></i>
                        <span class="text-white-50 small">Эрдэнэт хот, Баян-Өндөр сум,<br>М.Заал байр</span>
                    </div>
                </div>
            </div>

            {{-- Ажлын цаг & Линк --}}
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">
                    <i class="bi bi-clock me-2 text-warning"></i>Ажлын цаг
                </h6>
                <div class="d-flex flex-column gap-1 mb-3">
                    <div class="d-flex justify-content-between">
                        <span class="text-white-50 small">Даваа — Баасан</span>
                        <span class="text-white small fw-semibold">08:00 — 22:00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-white-50 small">Бямба — Ням</span>
                        <span class="text-white small fw-semibold">09:00 — 21:00</span>
                    </div>
                </div>
                <div class="d-flex flex-column gap-1">
                    <a href="/" class="footer-link small"><i class="bi bi-chevron-right me-1"></i>Нүүр</a>
                    <a href="/schedule" class="footer-link small"><i class="bi bi-chevron-right me-1"></i>Хуваарь</a>
                    <a href="/book" class="footer-link small"><i class="bi bi-chevron-right me-1"></i>Заал захиалах</a>
                    <a href="/login" class="footer-link small"><i class="bi bi-chevron-right me-1"></i>Нэвтрэх</a>
                </div>
            </div>

        </div>

        <hr style="border-color:rgba(255,255,255,0.08);margin:24px 0">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p class="text-white-50 small mb-0">
                © {{ date('Y') }} М.Заал — Спортын Заал Захиалгын Систем. Бүх эрх хуулиар хамгаалагдсан.
            </p>
            <p class="text-white-50 small mb-0">
                Эрдэнэт хот, Монгол Улс
            </p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showTab(tabId, el) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('d-none'));
    document.getElementById(tabId).classList.remove('d-none');
    document.querySelectorAll('.nav-pills .nav-link').forEach(btn => btn.classList.remove('active'));
    el.classList.add('active');
}
</script>
@stack('scripts')

</body>
</html>