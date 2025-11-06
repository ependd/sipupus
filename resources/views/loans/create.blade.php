@extends('layoutes.main')

{{-- 1. Tambahkan CSS untuk Select2 (Penting untuk styling) --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Transaksi Peminjaman</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('loans.index') }}">Daftar Pinjaman</a></li>
        <li class="breadcrumb-item active">Formulir Peminjaman</li>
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
    
    {{-- Menggunakan Layout Card agar Rapi --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Form Peminjaman Buku
        </div>
        <div class="card-body">
            <form action="{{ route('loans.store') }}" method="POST">
                @csrf
                
                {{-- Pilih Member (Dengan Select2 untuk pencarian) --}}
                <div class="mb-3">
                    <label for="student-select" class="form-label">Pilih Anggota (Cari NIS atau Nama)</label>
                    <select class="form-select" id="student-select" name="student_nis" required>
                        <option value="">Cari berdasarkan NIS atau Nama...</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->nis }}">{{ $student->nama }} ({{ $student->nis }})</option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Pilih Buku (Dengan Select2 untuk pencarian) --}}
                <div class="mb-3">
                    <label for="book-select" class="form-label">Pilih Buku (Cari Judul atau ISBN)</label>
                    <select class="form-select" id="book-select" name="book_id" required>
                        <option value="">Cari berdasarkan Judul atau ISBN...</option>
                        @foreach ($books as $book)
                            {{-- 
                                KOREKSI UTAMA: 
                                Menggunakan $book->title (sesuai Model Book Anda) 
                                BUKAN $book->book_title
                            --}}
                            <option value="{{ $book->id }}">
                                {{ $book->title }} (ISBN: {{ $book->isbn }}) - [Stok: {{ $book->stock }}]
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol Simpan dan Kembali (Sejajar) --}}
                <div class="d-flex mt-4">
                    <button type="submit" class="btn btn-primary me-2">Proses Peminjaman</button>
                    <a href="{{ route('loans.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Tambahkan JS untuk Select2 (Paling Penting untuk Fitur Cari) --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Inisialisasi Select2 untuk dropdown Member
    $('#student-select').select2({
        theme: "bootstrap-5", 
        placeholder: "Cari berdasarkan NIS atau Nama...",
    });
    
    // Inisialisasi Select2 untuk dropdown Buku
    $('#book-select').select2({
        theme: "bootstrap-5",
        placeholder: "Cari berdasarkan Judul atau ISBN...",
    });
});
</script>
@endsection