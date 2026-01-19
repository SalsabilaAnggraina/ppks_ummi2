<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $artikel->judul }} - PPKS UMMI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .content-body { line-height: 1.8; font-size: 1.1rem; }
        .article-img { width: 100%; max-height: 500px; object-fit: cover; border-radius: 15px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-5 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">← Kembali ke Beranda</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 mb-5">
                <img src="{{ asset('storage/'.$artikel->foto) }}" class="article-img mb-4">
                <h1 class="fw-bold mb-3">{{ $artikel->judul }}</h1>
                <p class="text-muted small">Diterbitkan pada: {{ $artikel->created_at->format('d M Y') }}</p>
                <hr>
                <div class="content-body">
                    {!! nl2br(e($artikel->deskripsi)) !!}
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-muted">
    &copy; 2026 Satgas PPKS UMMI
</footer>

</body>
</html>