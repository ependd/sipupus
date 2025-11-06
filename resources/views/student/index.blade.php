@extends('layoutes.main')

@section('content')
<style>
    /* ... (CSS Anda tidak berubah) ... */
    #mass-actions { display: none !important; }
    #mass-actions.show { display: flex !important; }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4">Data Anggota</h1>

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
            
            {{-- ... (Tombol Aksi dan Filter tidak berubah) ... --}}
            <div class="d-flex mb-2">
                <a href="{{ route('student.create') }}" class="btn btn-sm btn-primary me-2">Tambah Data</a>
                <button type="button" class="btn btn-sm btn-secondary me-2" id="toggle-select-all" title="Pilih semua data di halaman ini">
                    Pilih Semua
                </button>
                <div id="mass-actions" class="d-flex">
                    <button type="button" class="btn btn-sm btn-info me-2" id="print-all-btn" title="Cetak Kartu Terpilih">
                        <i class="fas fa-qrcode"></i> Cetak QR Massal
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" id="delete-all-btn" data-bs-toggle="modal" data-bs-target="#massDeleteModal" title="Hapus Data Terpilih">
                        <i class="fas fa-trash"></i> Hapus Massal
                    </button>
                </div>
            </div>
            <form action="{{ route('student.index') }}" method="GET" class="d-flex align-items-center ms-auto mb-2" style="max-width: 500px;">
                <label for="kelas" class="me-2">Kelas/Jabatan:</label>
                <select name="kelas" id="kelas" class="form-select form-select-sm me-2" style="width: 120px;">
                    <option value="">Semua</option>
                    @foreach (['Guru','Staf TU','7A','7B','7C','7D','7E','7F','7G','7H','7I','7J','7K', '8A','8B','8C','8D','8E','8F','8G','8H','8I','8J','8K', '9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $kelas)
                        <option value="{{ $kelas }}" {{ request('kelas') == $kelas ? 'selected' : '' }}>
                            {{ $kelas }}
                        </option>
                    @endforeach
                </select>
                <label for="status" class="me-2 ms-2">Status:</label>
                <select name="status" id="status" class="form-select form-select-sm me-2" style="width: 100px;">
                    <option value="Aktif" {{ $status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Lulus" {{ $status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                </select>
                <button type="submit" class="btn btn-sm btn-secondary">Tampilkan</button>
            </form>
        </div>

        <div class="card-body">
            {{-- Form Hapus Massal --}}
            <form id="mass-action-form" method="POST" action="{{ route('student.mass_destroy') }}"> 
                @csrf
                
                <table id="datatablesSimple" class="table table-bordered table-hover table-sm">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th style="width: 70px;">No.</th> 
                            <th style="width: 80px;">NIS/NIP</th>
                            <th>Nama</th>
                            <th style="width: 70px;">Kelas/Jabatan</th>
                            <th style="width: 120px;">Jenis Kelamin</th>
                            <th style="width: 90px;">Status</th>
                            <th style="width: 160px;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($student as $k)
                        <tr>
                            <td>
                                <input type="checkbox" name="selected_members[]" class="member-checkbox me-2" value="{{ $k->nis }}">
                                {{ $loop->iteration }}
                            </td>
                            <td>{{ $k->nis }}</td>
                            <td class="text-left">{{ $k->nama }}</td>
                            <td>{{ $k->kelas }}</td>
                            <td>{{ $k->jenis_kelamin ? ($k->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan') : '-' }}</td>
                            <td>
                                @if($k->status == 'Aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Lulus</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <div class="d-flex justify-content-center"> 
                                    <a href="{{ route('student.print_card', $k->nis) }}" target="_blank" class="btn btn-sm btn-info me-1" title="Cetak Kartu Individual">
                                        <i class="fas fa-qrcode"></i>
                                    </a>
                                    <a href="{{ route('student.detail', $k->nis) }}" class="btn btn-sm btn-primary me-1" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('student.edit', $k->nis) }}" class="btn btn-sm btn-warning me-1" title="Ubah">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- Tombol Hapus Satuan (HANYA MENTRIGGER MODAL) --}}
                                    <button type="button" class="btn btn-sm btn-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $k->nis }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        {{-- !!! MODAL DIHAPUS DARI SINI !!! --}}
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data anggota</td>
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
@foreach ($student as $k)
<div class="modal fade" id="deleteModal{{ $k->nis }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus <strong>{{ $k->nama }} ({{ $k->nis }})</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                {{-- Ini adalah form-nya sendiri, sekarang aman --}}
                <form action="{{ route('student.destroy', $k->nis) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- MODAL KONFIRMASI HAPUS MASSAL (BS5) --}}
<div class="modal fade" id="massDeleteModal" tabindex="-1" role="dialog" aria-labelledby="massDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="massDeleteModalLabel">Konfirmasi Hapus Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Anda yakin ingin menghapus <strong><span id="selected-count"></span></strong> data anggota yang terpilih?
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
        const memberCheckboxes = $('.member-checkbox'); 
        const checkedCount = memberCheckboxes.filter(':checked').length;
        const totalCount = memberCheckboxes.length;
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
        const memberCheckboxes = $('.member-checkbox');
        const totalCount = memberCheckboxes.length;
        const checkedCount = memberCheckboxes.filter(':checked').length;
        const selectAll = checkedCount !== totalCount;
        memberCheckboxes.prop('checked', selectAll);
        toggleMassActions();
    });
    $(document).on('change', '.member-checkbox', function() {
        toggleMassActions();
    });
    toggleMassActions();
    $('#print-all-btn').on('click', function() {
        const memberCheckboxes = $('.member-checkbox');
        const selectedNis = memberCheckboxes.filter(':checked').map(function() {
            return $(this).val();
        }).get();
        if (selectedNis.length === 0) {
            alert('Pilih setidaknya satu member untuk dicetak.');
            return;
        }
        const queryString = selectedNis.map(nis => 'nis[]=' + nis).join('&');
        const massPrintUrl = '{{ route("student.print_mass_card") }}?' + queryString; 
        window.open(massPrintUrl, '_blank');
    });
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