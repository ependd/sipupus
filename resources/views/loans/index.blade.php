@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Daftar Peminjaman Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Manajemen Transaksi Peminjaman dan Pengembalian</li>
    </ol>

    {{-- Notifikasi sukses & error --}}
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    html: `{!! session('success') !!}`,
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: "{{ session('error') }}",
                });
            });
        </script>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <a href="{{ route('loans.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Tambah Peminjaman
            </a>

            <form action="{{ route('loans.index') }}" method="GET" class="d-flex align-items-center ms-auto">
                <label for="status" class="me-2">Status:</label>
                <select name="status" id="status" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ request('status') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </form>
        </div>

        <div class="card-body">
            <table id="datatablesSimple" class="table table-bordered table-hover table-sm">
                <thead class="bg-primary text-white text-center">
                    <tr>
                        <th>No.</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Denda (Est.)</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @php $today = \Carbon\Carbon::today(); @endphp

                    @forelse ($loans as $loan)
                        @php
                            $currentFine = 0;
                            $daysLate = 0;
                            $dueDate = \Carbon\Carbon::parse($loan->due_date);

                            if ($loan->status == 'Dipinjam' && $today->isAfter($dueDate)) {
                                $daysLate = $dueDate->diffInDays($today);
                                $currentFine = $daysLate * $finePerDay;
                            } elseif ($loan->status == 'Terlambat') {
                                $currentFine = $loan->fine_incurred;
                            }
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $loan->student->nama ?? 'Siswa Dihapus' }} ({{ $loan->student_nis }})</td>
                            <td class="text-start">{{ $loan->book->title ?? 'Buku Dihapus' }}</td>
                            <td>{{ \Carbon\Carbon::parse($loan->date_borrowed)->format('d/m/Y') }}</td>
                            <td>{{ $dueDate->format('d/m/Y') }}</td>
                            <td>{{ $loan->date_returned ? \Carbon\Carbon::parse($loan->date_returned)->format('d/m/Y') : '-' }}</td>

                            <td class="text-danger fw-bold">
                                {{ $currentFine > 0 ? 'Rp ' . number_format($currentFine) : '-' }}
                            </td>

                            <td>
                                @if($loan->status == 'Dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @elseif($loan->status == 'Terlambat')
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    @if($today->isAfter($dueDate))
                                        <span class="badge bg-danger">Terlambat (Belum Kembali)</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @endif
                                @endif
                            </td>

                            <td class="text-nowrap">
                                @if($loan->status == 'Dipinjam')
                                    <button type="button" class="btn btn-sm btn-success return-btn" 
                                            data-loan-id="{{ $loan->id }}"
                                            data-book-title="{{ $loan->book->title ?? 'Buku Dihapus' }}"
                                            data-student-name="{{ $loan->student->nama ?? 'Siswa Dihapus' }}"
                                            data-days-late="{{ $daysLate }}"
                                            data-fine-amount="{{ $currentFine }}">
                                        Kembalikan
                                    </button>
                                    <form id="return-form-{{ $loan->id }}" 
                                          action="{{ route('loans.return', $loan->id) }}" 
                                          method="POST" style="display:none;"> 
                                          @csrf 
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Tidak ada data peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $loans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('tbody').on('click', '.return-btn', function() {
        const loanId = $(this).data('loan-id');
        const fineAmount = parseInt($(this).data('fine-amount'));
        const bookTitle = $(this).data('book-title');
        const studentName = $(this).data('student-name');
        const daysLate = $(this).data('days-late');

        // Jika tidak ada denda
        if (fineAmount === 0) {
            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                html: `<b>${studentName}</b> akan mengembalikan buku <b>"${bookTitle}"</b> tepat waktu.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kembalikan!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#return-form-' + loanId).submit();
                }
            });
        } 
        // Jika ada denda
        else {
            Swal.fire({
                title: 'Konfirmasi Pengembalian Terlambat',
                html: `
                    <p><b>${studentName}</b> akan mengembalikan buku <b>"${bookTitle}"</b>.</p>
                    <p class="text-danger mb-1"><b>Terlambat:</b> ${daysLate} hari</p>
                    <p><b>Total Denda:</b> Rp ${fineAmount.toLocaleString('id-ID')}</p>
                    <p>Pastikan denda telah dibayar sebelum melanjutkan.</p>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sudah Dibayar & Kembalikan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Buku Dikembalikan!',
                        text: 'Transaksi berhasil disimpan.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    setTimeout(() => {
                        $('#return-form-' + loanId).submit();
                    }, 1000);
                }
            });
        }
    });
});
</script>
@endsection
