@extends('layouts.user')

@section('title', $artikel->judul)

@section('content')
<section class="py-5">
    <div class="container">

        <div class="mb-4">
                    <a href="{{ route('user.edukasi') }}" class="btn btn-back-custom">
                        ← Kembali ke Edukasi
                    </a>
                </div>

        {{-- JUDUL --}}
        <div class="mb-4 text-center">
            <h1 class="fw-bold">{{ $artikel->judul }}</h1>
            <p class="text-muted">
                Dipublikasikan {{ $artikel->created_at->format('d M Y') }}
            </p>
        </div>

        {{-- GAMBAR --}}
        <div class="mb-4 text-center">
            <img src="{{ asset('storage/'.$artikel->foto) }}"
                 class="img-fluid rounded shadow"
                 style="max-height: 400px; object-fit: cover;">
        </div>

        {{-- ISI ARTIKEL --}}
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="content-artikel">
                    {!! nl2br(e($artikel->deskripsi)) !!}
                </div>

            </div>
        </div>

    </div>
</section>
@endsection
