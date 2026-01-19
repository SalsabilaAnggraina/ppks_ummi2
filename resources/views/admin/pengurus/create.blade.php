@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center">
    <div class="card border-0 shadow-lg" style="width: 100%; max-width: 800px; border-radius: 30px; overflow: hidden;">
        <div class="p-4 d-flex justify-content-between align-items-center" style="background: #1e3a8a; color: white;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fa fa-plus"></i>
                </div>
                <h5 class="mb-0 fw-bold">Tambah Baru</h5>
            </div>
            <a href="{{ route('admin.pengurus') }}" class="text-white text-decoration-none"><i class="fa fa-times fa-lg"></i></a>
        </div>

        <div class="card-body p-5">
            <form action="{{ route('admin.pengurus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="small fw-bold text-muted text-uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" placeholder="Masukkan nama lengkap..." required>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Jabatan</label>
                        <select name="jabatan" class="form-select border-0 bg-light p-3" style="border-radius: 12px;">
                            <option value="" disabled selected>Pilih Jabatan</option>
                            <option value="Ketua">Ketua Satgas</option>
                            <option value="Wakil Ketua">Wakil Ketua Satgas</option>
                            <option value="Sekretaris">Sekretaris</option>
                            <option value="Bendahara">Bendahara</option>
                            <option value="Divisi Edukasi">Divisi Edukasi</option>
                            <option value="Divisi Penanganan">Divisi Penanganan</option>
                            <option value="Divisi Advokasi">Divisi Advokasi</option>
                            <option value="Anggota">Anggota</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Periode</label>
                        <select name="periode" class="form-select border-0 bg-light p-3" style="border-radius: 12px;" required>
                            @php
                                $year = date('Y');
                            @endphp
                            @for ($i = $year - 5; $i <= $year + 5; $i++)
                                <option value="{{ $i }}-{{ $i+1 }}">{{ $i }}-{{ $i+1 }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Status</label>
                        <select name="status" class="form-select border-0 bg-light p-3" style="border-radius: 12px;">
                            <option value="aktif">Aktif</option>
                            <option value="tidak aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-2">Upload Foto</label>
                        <div class="input-group">
                            <input type="file" name="foto" class="form-control border-0 bg-light p-3" style="border-radius: 12px;" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.pengurus') }}" class="btn btn-outline-light w-100 py-3 fw-bold text-muted" style="border-radius: 15px; border: 1px solid #eee;">Kembali</a>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" style="border-radius: 15px; background: #1e3a8a; border: none;">
                            <i class="fa fa-paper-plane me-2"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection