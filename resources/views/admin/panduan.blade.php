@extends('layouts.app')
@section('header_title', 'Buku Panduan Admin')

@section('content')
<div class="card border-0 p-5 shadow-sm" style="border-radius: 35px; background: white;">
    <div class="row align-items-center mb-5">
        <div class="col-auto">
            <div class="bg-primary d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px; border-radius: 20px; background: #254296 !important;">
                <i class="fa-solid fa-book text-white fs-3"></i>
            </div>
        </div>
        <div class="col">
            <h2 class="fw-bold mb-0 text-dark">Guide Book Admin</h2>
            <p class="text-muted mb-0">Panduan Penggunaan Dashboard Satgas PPKS UMMI</p>
        </div>
    </div>

    <div class="ms-3 pt-2">
        <div class="d-flex gap-4 mb-5">
            <div class="fw-bold d-flex align-items-center justify-content-center text-primary shadow-sm" style="min-width: 45px; height: 45px; background: #eff6ff; border-radius: 12px;">1</div>
            <div>
                <h5 class="fw-bold">Manajemen Pengurus</h5>
                <p class="text-muted lh-lg">Gunakan menu <strong>Kelola Pengurus</strong> untuk memperbarui personel Satgas. Anda bisa mengunggah foto profil langsung dari komputer Anda.</p>
                <ul class="text-muted">
                    <li><strong>Periode Aktif:</strong> Tampil di landing page utama.</li>
                    <li><strong>Arsip Alumni:</strong> Riwayat pengurus terdahulu.</li>
                </ul>
            </div>
        </div>

        <div class="d-flex gap-4 mb-5">
            <div class="fw-bold d-flex align-items-center justify-content-center text-primary shadow-sm" style="min-width: 45px; height: 45px; background: #eff6ff; border-radius: 12px;">2</div>
            <div>
                <h5 class="fw-bold">Mengelola Konten Edukasi</h5>
                <p class="text-muted lh-lg">Menu <strong>Kelola Artikel</strong> digunakan untuk mengunggah materi edukasi. Cukup isi judul, isi materi, dan upload gambar sampul terbaik.</p>
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="fw-bold d-flex align-items-center justify-content-center text-primary shadow-sm" style="min-width: 45px; height: 45px; background: #eff6ff; border-radius: 12px;">3</div>
            <div>
                <h5 class="fw-bold">Hotline Kontak</h5>
                <p class="text-muted lh-lg">Pastikan nomor WhatsApp selalu aktif. Format nomor adalah <strong>628xxx</strong> agar fitur "Klik untuk Chat" berfungsi sempurna.</p>
            </div>
        </div>
    </div>
</div>
@endsection