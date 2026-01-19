@extends('layouts.app')
@section('header_title', 'Manajemen Pengurus')

@section('content')
<div class="card border-0 shadow-sm p-4" style="border-radius: 24px; background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="bg-light p-1 d-flex gap-1" style="border-radius: 12px;">
            <button onclick="filterStatus('aktif')" id="tab-aktif" class="btn btn-white shadow-sm px-4 fw-bold text-primary filter-tab" style="border-radius: 10px; font-size: 13px;">PERIODE AKTIF</button>
            {{-- PERUBAHAN NAMA: Menjadi Arsip Pengurus --}}
            <button onclick="filterStatus('tidak aktif')" id="tab-arsip" class="btn text-muted px-4 fw-bold filter-tab" style="border-radius: 10px; font-size: 13px;">ARSIP PENGURUS</button>
        </div>

        <div class="input-group" style="width: 350px;">
            <span class="input-group-text bg-light border-0" style="border-radius: 15px 0 0 15px;">
                <i class="fa fa-search text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Cari nama atau jabatan..." style="border-radius: 0 15px 15px 0; font-size: 14px;">
        </div>
    </div>

    <a href="{{ route('admin.pengurus.create') }}" class="btn btn-primary w-100 py-3 fw-bold mb-4" style="border-radius: 15px; background: #2563eb; border: none; font-size: 16px;">
        <i class="fa fa-plus me-2"></i> Tambah Data Baru
    </a>

    <div class="table-responsive">
        <table class="table align-middle" id="pengurusTable">
            <thead class="text-muted small">
                <tr>
                    <th>FOTO</th>
                    <th>NAMA LENGKAP</th>
                    <th>JABATAN</th>
                    <th>PERIODE</th>
                    <th>STATUS</th>
                    <th class="text-end">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_pengurus as $pengurus)
                <tr class="pengurus-row" data-status="{{ strtolower($pengurus->status) }}">
                    <td>
                        @php
                            $url = asset('storage/' . $pengurus->foto);
                        @endphp
                        <img src="{{ $url }}" 
                            class="rounded-3 shadow-sm" 
                            width="45" height="45" 
                            style="object-fit: cover;"
                            onerror="this.onerror=null;this.src='https://via.placeholder.com/45?text=Error';">
                    </td>
                    <td class="fw-bold text-dark">{{ $pengurus->nama }}</td>
                    <td class="text-muted">{{ $pengurus->jabatan }}</td>
                    <td><span class="badge bg-light text-dark fw-normal">{{ $pengurus->periode }}</span></td>
                    <td>
                        @if(strtolower($pengurus->status) == 'aktif')
                            <span class="badge rounded-pill px-3" style="background: #dcfce7; color: #15803d;">Aktif</span>
                        @else
                            <span class="badge rounded-pill px-3" style="background: #fee2e2; color: #b91c1c;">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end align-items-center gap-2">
                            
                            @if(strtolower($pengurus->status) == 'aktif')
                                <a href="{{ route('admin.pengurus.edit', $pengurus->id) }}" 
                                class="btn btn-sm btn-light text-primary border-0 d-flex align-items-center justify-content-center" 
                                style="border-radius: 8px; width: 32px; height: 32px;" title="Edit Data">
                                    <i class="fa fa-edit"></i>
                                </a>
                            @else
                                <form id="restore-form-{{ $pengurus->id }}" action="{{ route('admin.pengurus.restore', $pengurus->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <button type="button" onclick="confirmRestore('{{ $pengurus->id }}')" 
                                        class="btn btn-sm btn-light text-warning border-0 d-flex align-items-center justify-content-center" 
                                        style="border-radius: 8px; width: 32px; height: 32px;" title="Aktifkan Kembali">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </button>
                            @endif
                            
                            <form id="delete-form-{{ $pengurus->id }}" action="{{ route('admin.pengurus.destroy', $pengurus->id) }}" method="POST" class="d-none">
                                @csrf 
                                @method('DELETE')
                            </form>
                            <button type="button" onclick="confirmDelete('{{ $pengurus->id }}')" 
                                    class="btn btn-sm btn-light text-danger border-0 d-flex align-items-center justify-content-center" 
                                    style="border-radius: 8px; width: 32px; height: 32px;" title="Hapus Data">
                                <i class="fa fa-trash"></i>
                            </button>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
// JavaScript tetap sama untuk handling filter tab
let currentFilter = 'aktif';

function filterStatus(status) {
    currentFilter = status; 
    
    document.querySelectorAll('.filter-tab').forEach(btn => {
        btn.classList.remove('btn-white', 'shadow-sm', 'text-primary');
        btn.classList.add('text-muted');
    });

    const activeBtn = (status === 'aktif') ? document.getElementById('tab-aktif') : document.getElementById('tab-arsip');
    activeBtn.classList.add('btn-white', 'shadow-sm', 'text-primary');
    activeBtn.classList.remove('text-muted');

    renderTable();
}

function renderTable() {
    const searchText = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('.pengurus-row');

    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const rowText = row.innerText.toLowerCase();
        
        const matchesStatus = (rowStatus === currentFilter);
        const matchesSearch = rowText.includes(searchText);

        if (matchesStatus && matchesSearch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Fungsi konfirmasi Restore
function confirmRestore(id) {
    Swal.fire({
        title: 'Aktifkan Pengurus?',
        text: "Data akan dikembalikan ke tab Periode Aktif dan bisa diedit kembali.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b', // warna kuning
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Aktifkan!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('restore-form-' + id).submit();
        }
    });
}

document.getElementById('searchInput').addEventListener('keyup', renderTable);

document.addEventListener('DOMContentLoaded', () => {
    filterStatus('aktif');
});
</script>

{{-- SweetAlert script tetap sama --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    @if(session('success'))
        Toast.fire({
            icon: 'success',
            title: "{{ session('success') }}"
        });
    @endif

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data arsip yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1e3a8a',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection