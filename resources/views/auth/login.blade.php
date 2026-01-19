<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | PPKS UMMI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #254296; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 40px; border-radius: 30px; width: 100%; max-width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .btn-primary { background: #254296; border: none; border-radius: 12px; padding: 12px; font-weight: 600; }
        .btn-primary:hover { background: #1e3a8a; }
        .form-control { border-radius: 12px; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="login-box text-center">
        <div class="mb-4 d-inline-block p-3 bg-primary bg-opacity-10 rounded-4">
            <i class="fa-solid fa-shield-heart text-primary fs-1"></i>
        </div>
        <h3 class="fw-bold mb-1">Admin PPKS</h3>
        <p class="text-muted mb-4 small">Silakan masuk ke dashboard anda</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3 text-start">
                <label class="small fw-bold text-muted mb-1">EMAIL</label>
                <input type="email" name="email" class="form-control" placeholder="admin@ummi.ac.id" required autofocus>
            </div>
            <div class="mb-4 text-start">
                <label class="small fw-bold text-muted mb-1">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3 shadow">Masuk Sekarang</button>
            <a href="/" class="text-muted text-decoration-none small">Kembali ke Beranda</a>
        </form>
    </div>
</body>
</html>