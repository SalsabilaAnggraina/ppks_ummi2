@extends('layouts.app')
@section('header_title', 'Pengaturan Hotline')

@section('content')
<div class="row g-4">
    <div class="col-md-7">
        <div class="card border-0 p-5 shadow-sm" style="border-radius: 35px; background: white;">
            <div class="d-flex align-items-center mb-5">
                <div class="p-4 bg-success bg-opacity-10 rounded-4 me-4 text-success shadow-sm">
                    <i class="fa-brands fa-whatsapp fa-3x"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-1">Integrasi WhatsApp</h4>
                    <p class="text-muted mb-0">Atur nomor resmi Satgas PPKS untuk layanan aduan.</p>
                </div>
            </div>

            <form action="{{ route('admin.kontak.update') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-2 text-uppercase" style="letter-spacing: 1px;">Nomor Telepon (Format 62)</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light px-3" style="border-radius: 15px 0 0 15px;">+</span>
                        <input type="text" name="nomor_hp" class="form-control form-control-lg border-0 bg-light p-3 @error('nomor_hp') is-invalid @enderror" 
                               style="border-radius: 0 15px 15px 0; font-weight: 600;" 
                               value="{{ $nomor_hp->value ?? '' }}" 
                               placeholder="62812345678">
                    </div>
                    @error('nomor_hp')
                        <div class="text-danger small mt-2 fw-bold"><i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" 
                        style="border-radius: 18px; background: #254296; border: none; transition: 0.3s;">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 p-5 text-white shadow-sm" style="border-radius: 35px; background: #1e293b; position: relative; overflow: hidden;">
            <i class="fa-solid fa-shield-halved" style="position: absolute; right: -20px; top: -20px; font-size: 150px; opacity: 0.1;"></i>
            <h5 class="fw-bold mb-3" style="position: relative; z-index: 2;">Petunjuk Format</h5>
            <p class="small lh-lg mb-0" style="opacity: 0.8; position: relative; z-index: 2;">
                Gunakan kode negara <strong>62</strong> di awal nomor sebagai pengganti angka 0. Sistem akan memvalidasi agar input hanya berupa angka.
            </p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if($errors->has('nomor_hp'))
            Toast.fire({
                icon: 'error',
                title: 'Gagal menyimpan. Pastikan input hanya angka.'
            });
        @endif
    });
</script>
@endsection