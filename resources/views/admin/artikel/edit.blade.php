@extends('layouts.app')
@section('content')
<div class="container d-flex justify-content-center">
    <div class="card border-0 shadow-lg overflow-hidden" style="width: 100%; max-width: 800px; border-radius: 30px;">
        <div class="p-4 d-flex justify-content-between align-items-center" style="background: #1e3a8a; color: white;">
            <h5 class="mb-0 fw-bold"><i class="fa fa-edit me-2"></i> Edit Artikel</h5>
            <a href="{{ route('admin.artikel') }}" class="text-white"><i class="fa fa-times"></i></a>
        </div>
        
        <div class="card-body p-5">
            <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT')
                
                <div class="mb-4 text-center">
                    <label class="small fw-bold text-muted d-block mb-2">SAMPUL SAAT INI</label>
                    <img src="{{ asset('storage/'.$artikel->foto) }}" class="rounded-3 shadow-sm border" style="width: 200px; height: 120px; object-fit: cover;">
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-2 text-uppercase">Judul Artikel</label>
                    <input type="text" name="judul" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" value="{{ $artikel->judul }}" required>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-2 text-uppercase">Isi Materi</label>
                    <textarea name="deskripsi" rows="8" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" required>{{ $artikel->deskripsi }}</textarea>
                </div>

                <div class="mb-5">
                    <label class="small fw-bold text-muted mb-2 text-uppercase">Ganti Sampul (Opsional)</label>
                    <input type="file" name="foto" class="form-control border-0 bg-light p-3" style="border-radius: 12px;">
                </div>

                <div class="row">
                    <div class="col-6">
                        <a href="{{ route('admin.artikel') }}" class="btn btn-outline-light w-100 py-3 text-muted border-0 bg-light" style="border-radius: 15px;">Batal</a>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm border-0" style="border-radius: 15px; background: #1e3a8a;">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection