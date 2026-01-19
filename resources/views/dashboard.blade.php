@extends('layouts.app')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;"><i class="fa-solid fa-users"></i></div>
            <div>
                <small class="text-muted fw-bold text-uppercase" style="font-size: 11px;">Aktif</small>
                <h2 class="fw-bold mb-0">
                    {{-- Menghitung status 'aktif' --}}
                    {{ \App\Models\Pengurus::where('status', 'aktif')->count() }}
                </h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #fff7ed; color: #f97316;">
                <i class="fa-solid fa-box-archive"></i>
            </div>
            <div>
                <small class="text-muted fw-bold text-uppercase" style="font-size: 11px;">Arsip</small>
                <h2 class="fw-bold mb-0">
                    {{-- DISESUAIKAN: Menggunakan spasi agar sinkron dengan database ENUM --}}
                    {{ \App\Models\Pengurus::where('status', 'tidak aktif')->count() }}
                </h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #f5f3ff; color: #8b5cf6;"><i class="fa-solid fa-file-invoice"></i></div>
            <div>
                <small class="text-muted fw-bold text-uppercase" style="font-size: 11px;">Artikel</small>
                <h2 class="fw-bold mb-0">{{ \App\Models\Artikel::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card text-white" style="background: #22c55e;">
            <div class="stat-icon" style="background: rgba(255,255,255,0.2);"><i class="fa-solid fa-phone"></i></div>
            <div>
                <small class="fw-bold text-uppercase" style="font-size: 11px; opacity: 0.8;">Hotline WA</small>
                <h4 class="fw-bold mb-0">
                    @php
                        $nomor = \App\Models\Setting::where('key', 'nomor_hp')->first();
                    @endphp
                    +{{ $nomor ? $nomor->value : '628123456789' }}
                </h4>
            </div>
        </div>
    </div>
</div>

{{-- Portal Card Tetap Sama --}}
<div class="card border-0 shadow-sm text-white mb-4" 
     style="background: #254296; border-radius: 30px; position: relative; overflow: hidden; min-height: 200px;">
    <i class="fa-solid fa-shield-halved" 
       style="position: absolute; right: -20px; bottom: -30px; font-size: 250px; color: rgba(255,255,255,0.1); transform: rotate(-15deg);"></i>
    <div class="card-body p-5" style="position: relative; z-index: 2;">
        <div class="row">
            <div class="col-md-8">
                <h2 class="fw-bold mb-3">Portal Manajemen Konten & Keanggotaan</h2>
                <p class="mb-4" style="opacity: 0.9; font-size: 1.1rem; max-width: 600px;">
                    Gunakan dashboard ini untuk menjaga transparansi data Satgas dan edukasi publik Universitas Muhammadiyah Sukabumi.
                </p>
                <a href="{{ route('admin.panduan') }}" 
                   class="btn btn-outline-light px-4 py-2 d-inline-flex align-items-center gap-2" 
                   style="border-radius: 12px; border: 1px solid rgba(255,255,255,0.4); background: rgba(255,255,255,0.1); backdrop-filter: blur(5px);">
                    <i class="fa-regular fa-circle-question"></i>
                    <span class="fw-bold">Buka Panduan</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection