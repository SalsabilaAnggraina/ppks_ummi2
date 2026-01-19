@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center">
    <div class="card border-0 shadow-lg" style="width: 100%; max-width: 800px; border-radius: 30px; overflow: hidden;">
        
        <div class="p-4 d-flex justify-content-between align-items-center" style="background: #1e3a8a; color: white;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fa fa-pen-to-square"></i>
                </div>
                <h5 class="mb-0 fw-bold">Edit Data Pengurus</h5>
            </div>
            <a href="{{ route('admin.pengurus') }}" class="text-white text-decoration-none"><i class="fa fa-times fa-lg"></i></a>
        </div>

        <div class="card-body p-5">
            <form action="{{ route('admin.pengurus.update', $pengurus->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <img src="{{ asset('storage/'.$pengurus->foto) }}" 
                             class="rounded-4 shadow-sm border" 
                             width="120" height="120" 
                             style="object-fit: cover; border: 4px solid #f8fafc !important;">
                        <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-primary p-2">
                            <i class="fa fa-camera"></i>
                        </span>
                    </div>
                    <p class="small text-muted mt-2 fw-bold text-uppercase">Foto Profil Saat Ini</p>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted text-uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control border-0 bg-light p-3" 
                           style="border-radius: 12px;" value="{{ $pengurus->nama }}" required>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Jabatan</label>
                        <select name="jabatan" class="form-select border-0 bg-light p-3" style="border-radius: 12px;" required>
                            @php
                                $jabatans = ['Ketua Satgas', 'Wakil Ketua Satgas', 'Sekretaris', 'Bendahara', 'Divisi Edukasi', 'Divisi Penanganan', 'Divisi Advokasi', 'Anggota'];
                            @endphp
                            @foreach($jabatans as $j)
                                <option value="{{ $j }}" {{ $pengurus->jabatan == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Periode</label>
                        <select name="periode" class="form-select border-0 bg-light p-3" style="border-radius: 12px;" required>
                            @for ($i = date('Y') - 3; $i <= date('Y') + 3; $i++)
                                @php $p = $i . '-' . ($i + 1); @endphp
                                <option value="{{ $p }}" {{ $pengurus->periode == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-md-6">
                        <label class="fw-bold mb-2 text-uppercase" style="font-size: 0.8rem;">Status Keaktifan</label>
                        <select name="status" class="form-control border-0 bg-light p-3" style="border-radius: 12px;">
                            <option value="aktif" {{ $pengurus->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak aktif" {{ $pengurus->status == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control border-0 bg-light p-3" style="border-radius: 12px;">
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.pengurus') }}" class="btn btn-outline-light w-100 py-3 fw-bold text-muted" 
                           style="border-radius: 15px; border: 1px solid #eee;">Batal</a>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" 
                                style="border-radius: 15px; background: #1e3a8a; border: none;">
                            <i class="fa fa-floppy-disk me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection