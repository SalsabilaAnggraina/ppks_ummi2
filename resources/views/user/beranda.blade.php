@extends('layouts.user')
@section('title', 'PPKS UMMI')

@section('content')
<div class="page-beranda">

<section class="hero">
    <div class="container">
        <h1>
            Bersama Ciptakan Kampus<br>
            <span>Aman & Terlindungi</span>
        </h1>

        <p>
            Satuan Tugas Pencegahan dan Penanganan Kekerasan Seksual  
            Universitas Muhammadiyah Sukabumi
        </p>

        <div class="hero-btns">
            <a href="#edukasi" class="btn-primary-custom">Pelajari Pencegahan</a>
            <a href="#satgas" class="btn-outline-custom">Struktur Satgas</a>
        </div>
    </div>
</section>

<section class="feature-section">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <h5>Edukasi</h5>
                    <p>
                        Sosialisasi dan edukasi mengenai pencegahan
                        kekerasan seksual di lingkungan kampus.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5>Perlindungan</h5>
                    <p>
                        Menjamin keamanan dan kerahasiaan identitas
                        korban secara menyeluruh.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <h5>Penanganan</h5>
                    <p>
                        Penanganan laporan secara profesional,
                        aman, dan sesuai prosedur.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="satgas" class="section bg-white">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title">Tim Satgas Kami</h2>
                <p class="section-subtitle">
                    Tim resmi yang siap mendampingi, melindungi, dan menangani laporan secara profesional.
                </p>
            <div class="section-action-row">
                <a href="{{ route('user.struktur') }}" class="btn-outline-custom dark">
                    Lihat Selengkapnya
                </a>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($pengurus->take(3) as $p)
            <div class="col-md-4">
                <div class="satgas-card text-center">
                    <img src="{{ asset('storage/'.$p->foto) }}">
                    <h5>{{ $p->nama }}</h5>
                    <small>{{ $p->jabatan }}</small>
                    <p class="periode">
                        Periode: {{ $p->periode }}
                    </p>

                    <span class="status {{ strtolower($p->status) }}">
                        {{ $p->status }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

<section id="edukasi" class="section">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title">Artikel Edukasi</h2>
            <p class="section-subtitle">
                Artikel edukasi yang membahas isu sosial, kesejahteraan, dan dinamika kehidupan sehari-hari.
            </p>
            <div class="section-action-row">
                <a href="{{ route('user.edukasi') }}" class="btn-outline-custom dark">
                    Lihat Selengkapnya
                </a>
            </div>
        </div>

        <<div class="row g-4 justify-content-center">
    @foreach($artikel->take(3) as $art)
        <div class="col-md-4">
            <a href="{{ route('artikel.detail', $art->id) }}" class="artikel-link">
                <div class="artikel-card">
                    <img src="{{ asset('storage/'.$art->foto) }}" alt="{{ $art->judul }}">
                    
                    <div class="artikel-body">
                        <h5>{{ $art->judul }}</h5>
                        <p>{{ Str::limit(strip_tags($art->deskripsi), 90) }}</p>

                        <span class="baca-selengkapnya">
                            Baca Selengkapnya →
                        </span>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>


<section class="section">
    <div class="container">
        <div class="cta">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h2 class="fw-bold mb-3">Perlu Bantuan?</h2>
                    <p>
                        Privasi dan keamanan Anda adalah prioritas kami.
                        Satgas PPKS UMMI siap mendampingi Anda
                        secara aman dan terpercaya.
                    </p>
                </div>

                <div class="col-md-6">
                    <div class="cta-card mb-3">
                        <small class="text-uppercase opacity-75">
                            Lapor Langsung
                        </small>
                        <p class="mb-0 fw-semibold">
                            Gedung D Lantai 2,<br>
                            Kampus UMMI
                        </p>
                    </div>

                    <div class="cta-card">
                        <small class="text-uppercase opacity-75">
                            Hubungi Kami
                        </small>
                        <p class="mb-0 fw-semibold">
                            <i class="bi bi-envelope"></i> ppks@ummi.ac.id
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

</div>
@endsection
