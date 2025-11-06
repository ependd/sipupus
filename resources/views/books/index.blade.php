@extends('layoutes.main')

@section('content')
<style>
    /* ... (CSS Anda tidak berubah) ... */
    #mass-actions { display: none !important; }
    #mass-actions.show { display: flex !important; }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4">Daftar Buku</h1> 

    {{-- ... (Pesan Sukses/Error tidak berubah) ... --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            {{-- ... (Tombol Aksi dan Filter tidak berubah) ... --}}
            <div class="d-flex mb-2">
                <a href="{{ route('books.create') }}" class="btn btn-sm btn-primary me-2">Tambah Data</a>
                <button type="button" class="btn btn-sm btn-secondary me-2" id="toggle-select-all" title="Pilih semua data di halaman ini">
                    Pilih Semua
                </button>
                <div id="mass-actions" class="d-flex">
                    <button type="button" class="btn btn-sm btn-danger" id="delete-all-btn" data-bs-toggle="modal" data-bs-target="#massDeleteModal" title="Hapus Data Terpilih">
                        <i class="fas fa-trash"></i> Hapus Massal
                    </button>
                </div>
            </div>
            <form action="{{ route('books.index') }}" method="GET" class="d-flex align-items-center ms-auto mb-2 flex-wrap" style="gap: 8px;">
                <label for="category_id" class="me-1 mb-0">Kategori:</label>
                <select name="category_id" id="category_id" class="form-select form-select-sm" style="width: 150px;">
                    <option value="">Semua</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <label for="status" class="me-1 mb-0">Status:</label>
                <select name="status" id="status" class="form-select form-select-sm" style="width: 120px;">
                    <option value="">Semua</option>
                    <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
                <button type="submit" class="btn btn-sm btn-secondary">Tampilkan</button>
            </form>
        </div>

        <div class="card-body">
            {{-- Form Hapus Massal (Action sudah benar, _method dihapus) --}}
            <form id="mass-action-form" method="POST" action="{{ route('books.mass_destroy') }}">
                @csrf
                
                <table id="datatablesSimple" class="table table-bordered table-hover table-sm">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th style="width: 70px;">No.</th> 
                            <th>Judul</th>
                            <th style="width: 130px;">Kategori</th>
                            <th style="width: 150px;">Pengarang</th>
                            <th style="width: 150px;">Penerbit</th>
                            <th style="width: 100px;">Stok Tersedia</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 140px;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($books as $book)
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_books[]" class="book-checkbox me-2" value="{{ $book->id }}">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="text-start">{{ $book->title }}</td>
                                <td>{{ $book->category->name ?? '-' }}</td>
                                <td>{{ $book->author->name ?? '-' }}</td>
                                <td>{{ $book->publisher->name ?? '-' }}</td>
                                <td>{{ $book->available }} / {{ $book->stock }}</td>
                                <td class="text-center">
                                    @if($book->status == 'Tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Dipinjam</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-info me-1" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning me-1" title="Ubah">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        {{-- Tombol Hapus Satuan (HANYA MENTRIGGER MODAL) --}}
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $book->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            {{-- !!! MODAL DIHAPUS DARI SINI !!! --}}
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada data buku</td>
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
@foreach ($books as $book)
<div class="modal fade" id="deleteModal{{ $book->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus buku <strong>{{ $book->title }}</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                {{-- Ini adalah form-nya sendiri, sekarang aman --}}
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- MODAL KONFIRMASI HAPUS MASSAL --}}
<div class="modal fade" id="massDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Anda yakin ingin menghapus <strong><span id="selected-count"></span></strong> data buku yang terpilih?
                <br><span class="text-danger small">Tindakan ini tidak dapat dibatalkan.</span>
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
        const bookCheckboxes = $('.book-checkbox'); 
        const checkedCount = bookCheckboxes.filter(':checked').length;
        const totalCount = bookCheckboxes.length;
        $('#selected-count').text(checkedCount);
        if (checkedCount > 0) {
            massActionsDiv.addClass('show');
        } else {
            massActionsDiv.removeClass('show');
        }
        const allSelected = (checkedCount > 0 && checkedCount === totalCount);
        toggleSelectAllBtn.text(allSelected ? 'Batal Pilih' : 'Pilih Semua');
    }
    toggleSelectAllBtn.on('click', function() {
        const bookCheckboxes = $('.book-checkbox');
        const totalCount = bookCheckboxes.length;
        const checkedCount = bookCheckboxes.filter(':checked').length;
        const selectAll = checkedCount !== totalCount;
        bookCheckboxes.prop('checked', selectAll);
        toggleMassActions();
    });
    $(document).on('change', '.book-checkbox', function() {
        toggleMassActions();
    });
    toggleMassActions();
    
    // PERBAIKAN JS: Menyesuaikan dengan form HTML
    $('#confirm-delete-all').on('click', function() {
        const modalElement = document.getElementById('massDeleteModal');
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
        massActionForm.submit();
    });

    setTimeout(function() {
        const datatableElement = document.getElementById('datatablesSimple');
        if (datatableElement && datatableElement.datatable) {
            const dt = datatableElement.datatable;
            dt.on('datatable.page', function() {
                setTimeout(toggleMassActions, 100);
            });
            dt.on('datatable.perpage', function() {
                setTimeout(toggleMassActions, 100);
            });
            dt.on('datatable.sort', function() {
                setTimeout(toggleMassActions, 100);
            });
            dt.on('datatable.search', function() {
                setTimeout(toggleMassActions, 100);
            });
        }
    }, 500);
});
</script>
@endsection