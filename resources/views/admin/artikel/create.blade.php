@extends('layouts.app')
@section('content')
<div class="container d-flex justify-content-center">
    <div class="card border-0 shadow-lg overflow-hidden" style="width: 100%; max-width: 800px; border-radius: 30px;">
        <div class="p-4 d-flex justify-content-between align-items-center" style="background: #1e3a8a; color: white;">
            <h5 class="mb-0 fw-bold"><i class="fa fa-pen me-2"></i> Tulis Artikel Baru</h5>
            <a href="{{ route('admin.artikel') }}" class="text-white"><i class="fa fa-times"></i></a>
        </div>
        <div class="card-body p-5">
            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-2 text-uppercase">Judul Edukasi</label>
                    <input type="text" name="judul" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" placeholder="Contoh: Cara Pencegahan Kekerasan Seksual..." required>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-2 text-uppercase">Isi Materi</label>
                    <textarea name="deskripsi" rows="8" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" placeholder="Tuliskan isi materi secara lengkap..." required></textarea>
                </div>
                <div class="mb-5">
                    <label class="small fw-bold text-muted mb-2 text-uppercase">Upload Sampul Artikel</label>
                    <input type="file" name="foto" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" required>
                </div>
                <div class="row">
                    <div class="col-6"><a href="{{ route('admin.artikel') }}" class="btn btn-outline-light w-100 py-3 text-muted border-0 bg-light" style="border-radius: 15px;">Batal</a></div>
                    <div class="col-6"><button type="submit" class="btn btn-primary w-100 py-3 shadow-sm border-0" style="border-radius: 15px; background: #1e3a8a;">Terbitkan Sekarang</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection