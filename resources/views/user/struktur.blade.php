@extends('layouts.user')
@section('title', 'Struktur Satgas')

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
            <h2 class="section-title">Struktur Satgas PPKS</h2>
            <p class="section-subtitle">
                Tim yang bertugas dalam pencegahan dan penanganan kekerasan seksual
            </p>
        </div>

        {{-- pengurus --}}
        <div class="row g-4 justify-content-center">
            @foreach($pengurus as $p)
            <div class="col-md-3">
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

@endsection
