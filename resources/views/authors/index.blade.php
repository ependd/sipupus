@extends('layoutes.main')
{{-- Link CSS dan JS sudah dimuat oleh layoutes/main.blade.php --}}

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Data Master Penulis</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Manajemen Data Penulis Buku</li>
    </ol>

    {{-- Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            
            {{-- KIRI: Tombol Aksi (Tambah, Pilih Semua, Hapus Massal) --}}
            <div class="d-flex mb-2">
                
                {{-- Tombol Tambah Penulis --}}
                <a href="{{ route('authors.create') }}" class="btn btn-sm btn-primary me-2">
                    <i class="fas fa-plus"></i> Tambah Penulis
                </a>
                
                {{-- Tombol Pilih Semua (dengan margin kanan) --}}
                <button type="button" class="btn btn-sm btn-secondary me-2" id="toggle-select-all" title="Pilih semua data">
                    Pilih Semua
                </button>
                
                {{-- Tombol Hapus Massal (Muncul saat data dipilih) --}}
                <div id="mass-actions" style="display: none;">
                    <button type="button" class="btn btn-sm btn-danger" id="delete-all-btn" data-bs-toggle="modal" data-bs-target="#massDeleteModal" title="Hapus Data Terpilih">
                        <i class="fas fa-trash"></i> Hapus Massal
                    </button>
                </div>
            </div>

            <div class="form-inline ml-auto mb-2">
                {{-- (Tempat untuk Filter) --}}
            </div>
            
        </div>
        <div class="card-body">
            
            {{-- FORM UTAMA UNTUK AKSI HAPUS MASSAL --}}
            {{-- PERBAIKAN: Pastikan @method('DELETE') tidak ada di sini --}}
            <form id="mass-action-form" method="POST" action="{{ route('authors.mass_destroy') }}"> 
                @csrf
                
                <table id="datatablesSimple" class="table table-bordered table-hover table-sm">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th style="width: 70px;">No.</th>
                            <th>Nama Penulis</th>
                            <th>Jumlah Buku</th>
                            <th style="width: 150px;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($authors as $author)
                        <tr>
                            {{-- Checkbox dan Nomor Urut --}}
                            <td>
                                {{-- Gunakan name="selected_authors[]" sesuai Controller --}}
                                <input type="checkbox" name="selected_authors[]" class="author-checkbox me-2" value="{{ $author->id }}">
                                {{ $loop->iteration }}
                            </td>
                            <td>{{ $author->name }}</td>
                            <td class="text-center">{{ $author->books->count() }}</td> 
                            <td class="text-nowrap text-center">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-sm btn-warning me-1" title="Ubah">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                {{-- Tombol Hapus (Modal) --}}
                                <button type="button" class="btn btn-sm btn-danger" title="Hapus" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal{{ $author->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        
                        {{-- !!! MODAL DIHAPUS DARI SINI !!! --}}

                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada data penulis.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </form> {{-- </form> SELESAI DI SINI --}}
        </div>
    </div>
</div>

{{-- ============================================= --}}
{{-- !!! PERBAIKAN: SEMUA MODAL PINDAH KE SINI !!! --}}
{{-- ============================================= --}}

{{-- MODAL HAPUS SATUAN (DI LUAR FORM MASSAL) --}}
@foreach ($authors as $author)
<div class="modal fade" id="deleteModal{{ $author->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('authors.destroy', $author->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Anda yakin ingin menghapus penulis: <strong>{{ $author->name }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach


{{-- MODAL KONFIRMASI HAPUS MASSAL --}}
<div class="modal fade" id="massDeleteModal" tabindex="-1" role="dialog" aria-labelledby="massDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="massDeleteModalLabel">Konfirmasi Hapus Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Anda yakin ingin menghapus <strong><span id="selected-count"></span></strong> data penulis yang terpilih?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-all">Ya, Hapus Semua</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    const toggleSelectAllBtn = $('#toggle-select-all'); 
    const massActionsDiv = $('#mass-actions');
    const massActionForm = $('#mass-action-form');
    
    // Fungsi untuk menghitung data yang dipilih
    function toggleMassActions() {
        // PERBAIKAN: Ganti class selector ke .author-checkbox
        const authorCheckboxes = $('.author-checkbox'); 
        
        const checkedCount = authorCheckboxes.filter(':checked').length;
        const totalCount = authorCheckboxes.length;
        
        // Update hitungan di modal
        $('#selected-count').text(checkedCount);
        
        if (checkedCount > 0) {
            massActionsDiv.show();
        } else {
            massActionsDiv.hide();
        }

        // Update status tombol "Pilih Semua"
        const allSelected = (totalCount > 0 && checkedCount === totalCount);
        toggleSelectAllBtn.text(allSelected ? 'Batal Pilih' : 'Pilih Semua');
    }

    // Event: TOMBOL PILIH SEMUA BARU (Toggle Button)
    toggleSelectAllBtn.on('click', function() {
        // PERBAIKAN: Ganti class selector ke .author-checkbox
        const authorCheckboxes = $('.author-checkbox');
        
        const totalCount = authorCheckboxes.length;
        const checkedCount = authorCheckboxes.filter(':checked').length;
        
        const selectAll = checkedCount !== totalCount;

        authorCheckboxes.prop('checked', selectAll);
        toggleMassActions();
    });


    // Event: Ceklis Individu (Menggunakan event delegation)
    // PERBAIKAN: Ganti class selector ke .author-checkbox
    $('tbody').on('change', '.author-checkbox', function() {
        toggleMassActions();
    });

    // Inisialisasi: Sembunyikan aksi massal saat load
    toggleMassActions();
    
    // -----------------------------------------------------
    // LOGIKA HAPUS MASSAL (Sudah Benar)
    // -----------------------------------------------------
    
    // Konfirmasi dan Submit Form Hapus Massal
    $('#confirm-delete-all').on('click', function() {
        $('#massDeleteModal').modal('hide'); 
        massActionForm.submit();
    });

    // -----------------------------------------------------
    // EVENT LISTENER UNTUK DATATABLESSIMPLE
    // -----------------------------------------------------
    
    const datatable = document.getElementById('datatablesSimple');
    
    if (datatable) {
        // Fungsi ini akan dijalankan setiap kali tabel di-render ulang
        const handleDatatableChange = () => {
            // Beri jeda 0ms agar DOM selesai di-render ulang
            setTimeout(toggleMassActions, 0);
        };

        // Event saat ganti halaman
        datatable.addEventListener('datatable.page', handleDatatableChange);
        // Event saat ganti jumlah entri (misal: 10 ke 25)
        datatable.addEventListener('datatable.perpage', handleDatatableChange);
        // Event saat sorting
        datatable.addEventListener('datatable.sort', handleDatatableChange);
        // Event saat mencari (search)
        datatable.addEventListener('datatable.search', handleDatatableChange);
    }
});
</script>
@endsection