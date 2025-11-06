@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Data Master Penerbit</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Manajemen Data Penerbit Buku</li>
    </ol>

    {{-- ... (Pesan Sukses/Error tidak berubah) ... --}}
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
            {{-- ... (Tombol Aksi tidak berubah) ... --}}
            <div class="d-flex mb-2">
                <a href="{{ route('publishers.create') }}" class="btn btn-sm btn-primary me-2">
                    <i class="fas fa-plus"></i> Tambah Penerbit
                </a>
                <button type="button" class="btn btn-sm btn-secondary me-2" id="toggle-select-all" title="Pilih semua data">
                    Pilih Semua
                </button>
                <div id="mass-actions" style="display: none;">
                    <button type="button" class="btn btn-sm btn-danger" id="delete-all-btn" data-bs-toggle="modal" data-bs-target="#massDeleteModal" title="Hapus Data Terpilih">
                        <i class="fas fa-trash"></i> Hapus Massal
                    </button>
                </div>
            </div>
            <div class="form-inline ml-auto mb-2">
            </div>
        </div>
        <div class="card-body">
            
            {{-- Form Hapus Massal (@method('DELETE') dihapus) --}}
            <form id="mass-action-form" method="POST" action="{{ route('publishers.mass_destroy') }}"> 
                @csrf
                
                <table id="datatablesSimple" class="table table-bordered table-hover table-sm">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th style="width: 70px;">No.</th>
                            <th>Nama Penerbit</th>
                            <th>Jumlah Buku</th>
                            <th style="width: 150px;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($publishers as $publisher)
                        <tr>
                            <td>
                                <input type="checkbox" name="selected_publishers[]" class="publisher-checkbox me-2" value="{{ $publisher->id }}">
                                {{ $loop->iteration }}
                            </td>
                            <td>{{ $publisher->name }}</td>
                            <td class="text-center">{{ $publisher->books->count() }}</td> 
                            <td class="text-nowrap text-center">
                                <a href="{{ route('publishers.edit', $publisher->id) }}" class="btn btn-sm btn-warning me-1" title="Ubah">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- Tombol Hapus Satuan (HANYA MENTRIGGER MODAL) --}}
                                <button type="button" class="btn btn-sm btn-danger" title="Hapus" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal{{ $publisher->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        {{-- !!! MODAL DIHAPUS DARI SINI !!! --}}
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada data penerbit.</td>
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
@foreach ($publishers as $publisher)
<div class="modal fade" id="deleteModal{{ $publisher->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{-- Ini adalah form-nya sendiri, sekarang aman --}}
            <form action="{{ route('publishers.destroy', $publisher->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Anda yakin ingin menghapus penerbit: <strong>{{ $publisher->name }}</strong>?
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
                Anda yakin ingin menghapus <strong><span id="selected-count"></span></strong> data penerbit yang terpilih?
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
{{-- ... (SEMUA KODE JAVASCRIPT ANDA TIDAK BERUBAH) ... --}}
<script>
$(document).ready(function() {
    const toggleSelectAllBtn = $('#toggle-select-all'); 
    const massActionsDiv = $('#mass-actions');
    const massActionForm = $('#mass-action-form');
    
    function toggleMassActions() {
        const publisherCheckboxes = $('.publisher-checkbox'); 
        const checkedCount = publisherCheckboxes.filter(':checked').length;
        const totalCount = publisherCheckboxes.length;
        $('#selected-count').text(checkedCount);
        if (checkedCount > 0) {
            massActionsDiv.show();
        } else {
            massActionsDiv.hide();
        }
        const allSelected = (totalCount > 0 && checkedCount === totalCount);
        toggleSelectAllBtn.text(allSelected ? 'Batal Pilih' : 'Pilih Semua');
    }
    toggleSelectAllBtn.on('click', function() {
        const publisherCheckboxes = $('.publisher-checkbox');
        const totalCount = publisherCheckboxes.length;
        const checkedCount = publisherCheckboxes.filter(':checked').length;
        const selectAll = checkedCount !== totalCount;
        publisherCheckboxes.prop('checked', selectAll);
        toggleMassActions();
    });
    $('tbody').on('change', '.publisher-checkbox', function() {
        toggleMassActions();
    });
    toggleMassActions();
    $('#confirm-delete-all').on('click', function() {
        $('#massDeleteModal').modal('hide'); 
        massActionForm.submit();
    });
    const datatable = document.getElementById('datatablesSimple');
    if (datatable) {
        const handleDatatableChange = () => {
            setTimeout(toggleMassActions, 0);
        };
        datatable.addEventListener('datatable.page', handleDatatableChange);
        datatable.addEventListener('datatable.perpage', handleDatatableChange);
        datatable.addEventListener('datatable.sort', handleDatatableChange);
        datatable.addEventListener('datatable.search', handleDatatableChange);
    }
});
</script>
@endsection