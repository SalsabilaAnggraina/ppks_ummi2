@extends('layouts.app')
@section('header_title', 'Manajemen Artikel')

@section('content')
<style>
    .highlight {
        background-color: #ffeb3b;
        color: #000;
        padding: 0 2px;
        border-radius: 4px;
        font-weight: bold;
    }
</style>

<div class="card border-0 shadow-sm p-4" style="border-radius: 24px;">
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;"><i class="fa fa-search text-muted"></i></span>
                <input type="text" id="searchArtikel" class="form-control border-0 bg-light" placeholder="Cari judul atau isi materi..." style="border-radius: 0 12px 12px 0;">
            </div>
        </div>
        <div class="col-md-4 text-end">
            <input type="date" id="filterDate" class="form-control border-0 bg-light p-2" style="border-radius: 12px;">
        </div>
    </div>

    <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary w-100 py-3 fw-bold mb-4 shadow-sm" style="border-radius: 15px; background: #2563eb; border: none;">
        <i class="fa fa-plus me-2"></i> Tulis Artikel Baru
    </a>

    <div class="row" id="artikelContainer">
        @foreach($data_artikel as $art)
        <div class="col-md-4 mb-4 artikel-item" 
             data-judul="{{ $art->judul }}" 
             data-deskripsi="{{ $art->deskripsi }}" 
             data-tanggal="{{ $art->created_at->format('Y-m-d') }}">
            
            <div class="card h-100 border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                <div class="position-relative">
                    <img src="{{ asset('storage/'.$art->foto) }}" class="card-img-top" style="height: 200px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x200?text=Foto+Tidak+Ditemukan'">
                    
                    <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm py-2 px-3" style="border-radius: 10px;">
                        <i class="fa fa-calendar-alt me-1 text-primary"></i> {{ $art->created_at->format('d M Y') }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-2 judul-text">{{ $art->judul }}</h5>
                    <p class="text-muted small mb-4 deskripsi-text">{{ Str::limit($art->deskripsi, 100) }}</p>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.artikel.edit', $art->id) }}" class="btn btn-light text-primary flex-fill fw-bold d-flex align-items-center justify-content-center" style="border-radius: 10px; height: 45px;">
                            <i class="fa fa-edit me-2"></i> Edit
                        </a>
                        <button type="button" onclick="confirmDeleteArtikel('{{ $art->id }}')" class="btn btn-light text-danger fw-bold d-flex align-items-center justify-content-center" style="border-radius: 10px; width: 45px; height: 45px;">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Notifikasi Sukses
    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true,
        background: '#ffffff', color: '#1e3a8a',
    });

    @if(session('success'))
        Toast.fire({ icon: 'success', title: "{{ session('success') }}" });
    @endif

    // Konfirmasi Hapus
    function confirmDeleteArtikel(id) {
        Swal.fire({
            title: 'Hapus Artikel?', text: "Artikel ini akan dihapus secara permanen!",
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#1e3a8a', cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal', customClass: { popup: 'rounded-5' }
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
        });
    }

    // Fungsi Search Perkata & Highlight
    const searchInput = document.getElementById('searchArtikel');
    const dateInput = document.getElementById('filterDate');
    const items = document.querySelectorAll('.artikel-item');

    function performFilter() {
        const query = searchInput.value.toLowerCase().trim();
        const selectedDate = dateInput.value;

        items.forEach(item => {
            const judulOriginal = item.getAttribute('data-judul');
            const deskripsiOriginal = item.getAttribute('data-deskripsi');
            const tanggal = item.getAttribute('data-tanggal');
            
            const judulElement = item.querySelector('.judul-text');
            const deskripsiElement = item.querySelector('.deskripsi-text');

            const matchesSearch = judulOriginal.toLowerCase().includes(query) || deskripsiOriginal.toLowerCase().includes(query);
            const matchesDate = !selectedDate || tanggal === selectedDate;

            if (matchesSearch && matchesDate) {
                item.style.display = 'block';
                
                // Highlight Logic
                if (query.length > 0) {
                    const regex = new RegExp(`(${query})`, 'gi');
                    judulElement.innerHTML = judulOriginal.replace(regex, '<span class="highlight">$1</span>');
                } else {
                    judulElement.innerHTML = judulOriginal;
                }
            } else {
                item.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', performFilter);
    dateInput.addEventListener('change', performFilter);
</script>
@endsection