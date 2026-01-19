@extends('layouts.user')
@section('title', 'Edukasi PPKS')

@section('content')

<section class="section bg-white">
    <div class="container">

        {{-- tombol kembali --}}
        <div class="mb-4">
            <a href="{{ route('user.beranda') }}" class="btn-outline-custom dark">
                ← Kembali ke Beranda
            </a>
        </div>

        {{-- header --}}
        <div class="section-header">
            <h2 class="section-title">Materi Edukasi</h2>
            <p class="section-subtitle">
                Informasi dan edukasi pencegahan kekerasan seksual di lingkungan kampus
            </p>
        </div>

        {{-- artikel --}}
        <div class="row g-4 justify-content-center">
            @foreach($artikel as $art)
            <div class="col-md-4">
                <div class="artikel-card">
                    <img src="{{ asset('storage/'.$art->foto) }}">
                    <div class="artikel-body">
                        <h5>{{ $art->judul }}</h5>
                        <p>{{ Str::limit(strip_tags($art->deskripsi), 100) }}</p>
                        <a href="{{ route('artikel.detail', $art->id) }}">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
