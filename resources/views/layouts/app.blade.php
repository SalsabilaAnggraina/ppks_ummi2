<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | PPKS UMMI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Sidebar */
        .sidebar { 
            width: 280px; height: 100vh; position: fixed; 
            background: #254296; color: white; display: flex; flex-direction: column;
            z-index: 1000;
        }

        .sidebar-header { padding: 40px 25px 30px; }

        .sidebar-brand { display: flex; align-items: center; gap: 15px; }

        .brand-logo { 
            width: 48px; height: 48px; background: white; border-radius: 14px; 
            display: flex; align-items: center; justify-content: center; color: #254296; font-size: 1.8rem;
        }

        /* Container Menu Utama */
        .sidebar-menu { flex: 1; padding: 10px 15px; }

        /* Menu Link */
        .nav-link { 
            display: flex; align-items: center; gap: 15px; padding: 14px 20px;
            color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 16px;
            margin-bottom: 8px; transition: 0.3s; font-weight: 500;
        }

        .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }

        /* Active Menu - Sesuai Gambar */
        .nav-link.active { 
            background: #3b82f6; 
            color: white; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); 
        }

        /* Section Bawah (Bottom) */
        .sidebar-bottom { 
            padding: 20px 15px 30px; 
            border-top: 1px solid rgba(255,255,255,0.1); 
        }

        .logout-btn { 
            color: #fca5a5 !important; 
            margin-top: 10px;
        }

        .nav-link i { font-size: 1.3rem; width: 25px; text-align: center; }

        /* Content Area */
        .main-content { margin-left: 280px; min-height: 100vh; }
        .top-nav { 
            padding: 20px 40px; background: white; border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .content-body { padding: 40px; }

        /* Cards Style (Persis Gambar) */
        .stat-card { 
            background: white; border-radius: 24px; border: none; padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 20px;
        }
        .stat-icon { 
            width: 60px; height: 60px; border-radius: 16px; 
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold" style="letter-spacing: 0.5px;">Admin PPKS</h6>
                    <small style="opacity: 0.5; font-size: 10px; text-transform: uppercase;">Ummi Dashboard</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-table-columns"></i> Dashboard
            </a>
            
            <a href="{{ route('admin.pengurus') }}" class="nav-link {{ request()->is('admin/pengurus*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-group"></i> Kelola Pengurus
            </a>
            
            <a href="{{ route('admin.artikel') }}" class="nav-link {{ request()->is('admin/artikel*') ? 'active' : '' }}">
                <i class="fa-solid fa-book-open"></i> Kelola Artikel
            </a>
            
            <a href="{{ route('admin.kontak') }}" class="nav-link {{ request()->routeIs('admin.kontak') ? 'active' : '' }}">
                <i class="fa-solid fa-phone"></i> Kontak
            </a>
        </div>

        <div class="sidebar-bottom">
            <a href="{{ route('admin.panduan') }}" class="nav-link {{ request()->routeIs('admin.panduan') ? 'active' : '' }}">
                <i class="fa-solid fa-tablet-screen-button"></i> Panduan
            </a>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link logout-btn border-0 bg-transparent w-100 text-start">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout Akun
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4 class="fw-bold mb-0">@yield('header_title', 'Ringkasan Data')</h4>
            
            <div class="user-avatar fw-bold" style="width: 45px; height: 45px; background: #dbeafe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1e40af; border: 2px solid #fff; shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                @php
                    $nameWords = explode(' ', Auth::user()->name);
                    $userInitials = '';
                    if (count($nameWords) >= 2) {
                        $userInitials = strtoupper(substr($nameWords[0], 0, 1) . substr($nameWords[1], 0, 1));
                    } else {
                        $userInitials = strtoupper(substr($nameWords[0], 0, 2));
                    }
                @endphp
                {{ $userInitials }}
            </div>
        </div>

        <div class="content-body">
            @yield('content')
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>