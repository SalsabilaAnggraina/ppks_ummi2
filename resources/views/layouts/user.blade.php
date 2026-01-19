<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Satgas PPKS UMMI')</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/user.css') }}">
</head>
<body>

{{-- ================= NAVBAR ================= --}}
<nav class="navbar navbar-expand sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('user.beranda') }}">
            <i class="bi bi-shield-check"></i>
            Satgas PPKS
            <small class="fw-normal ms-1">UMMI</small>
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}"
                   href="{{ route('user.beranda') }}">
                    Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.edukasi') ? 'active' : '' }}"
                   href="{{ route('user.edukasi') }}">
                    Edukasi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.struktur') ? 'active' : '' }}"
                   href="{{ route('user.struktur') }}">
                    Struktur
                </a>
            </li>
        </ul>
    </div>
</nav>

{{-- ================= KONTEN DINAMIS ================= --}}
<main>
    @yield('content')
</main>

{{-- ================= FOOTER ================= --}}
<footer class="footer-custom mt-5">
    <div class="container text-center py-5">

        <i class="bi bi-shield-check fs-2 mb-3 d-block"></i>

        <h6 class="fw-bold mb-1">SATGAS PPKS UMMI</h6>
        <small class="text-uppercase text-muted d-block mb-3">
            Universitas Muhammadiyah Sukabumi
        </small>

        <p class="small text-muted mx-auto" style="max-width: 500px;">
            Satgas PPKS UMMI hadir sebagai ruang aman dan terpercaya untuk pencegahan 
            serta penanganan kekerasan seksual di lingkungan kampus.
            Jangan ragu untuk mencari bantuan dan informasi.
        </p>

        <p class="fw-semibold mt-4 mb-2">
            Ikuti & hubungi kami
        </p>

        <div class="d-flex justify-content-center gap-3 fs-4">
            <a href="https://instagram.com/USERNAME_IG" target="_blank" class="text-dark">
                <i class="bi bi-instagram"></i>
            </a>
            <a href="https://facebook.com/USERNAME_FB" target="_blank" class="text-dark">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="mailto:email@ummi.ac.id" class="text-dark">
                <i class="bi bi-envelope"></i>
            </a>
        </div>

        <p class="small mt-4 text-muted mb-0">
            © 2026 Satgas PPKS UMMI · All rights reserved
        </p>
    </div>
</footer>


{{-- FLOATING WA --}}
@if(isset($nomor_hp) && $nomor_hp)
<a href="https://wa.me/{{ $nomor_hp->value }}" class="floating-wa" target="_blank">
    <i class="bi bi-whatsapp"></i>
</a>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
