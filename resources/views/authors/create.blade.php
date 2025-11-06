@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Penulis</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('authors.index') }}">Penulis</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    {{-- 
        Logika untuk menentukan tab mana yang harus aktif saat halaman dimuat ulang.
        Jika terjadi error pada 'author_file' (impor), tab Impor akan aktif.
        Jika tidak, tab Manual yang akan aktif.
    --}}
    @php
        $importFailed = $errors->has('author_file') || session('error');
        $manualFailed = $errors->has('name');
    @endphp

    {{-- Tampilkan Error Validasi Impor (jika ada) --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal Impor!</strong><br>
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- KARTU UTAMA (GABUNGAN) --}}
    <div class="card mb-4">
        <div class="card-header">
            {{-- Navigasi Tab (Menggunakan Bootstrap 5 Navs & Tabs) --}}
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    
                    {{-- Tombol Tab 1: Manual --}}
                    <button class="nav-link {{ !$importFailed ? 'active' : '' }}" 
                            id="nav-manual-tab" data-bs-toggle="tab" data-bs-target="#nav-manual" 
                            type="button" role="tab" aria-controls="nav-manual" aria-selected="{{ !$importFailed ? 'true' : 'false' }}">
                        Form Tambah Penulis (Manual)
                    </button>
                    
                    {{-- Tombol Tab 2: Impor --}}
                    <button class="nav-link {{ $importFailed ? 'active' : '' }}" 
                            id="nav-import-tab" data-bs-toggle="tab" data-bs-target="#nav-import" 
                            type="button" role="tab" aria-controls="nav-import" aria-selected="{{ $importFailed ? 'true' : 'false' }}">
                        <i class="fas fa-file-excel"></i> Impor dari Excel
                    </button>
                </div>
            </nav>
        </div>
        
        <div class="card-body">
            <div class="tab-content" id="nav-tabContent">
                
                {{-- KONTEN TAB 1: FORM MANUAL --}}
                <div class="tab-pane fade {{ !$importFailed ? 'show active' : '' }}" id="nav-manual" role="tabpanel" aria-labelledby="nav-manual-tab">
                    
                    <form action="{{ route('authors.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Penulis</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required maxlength="50" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex mt-4">
                            {{-- Ganti 'mr-2' (BS4) menjadi 'me-2' (BS5) untuk margin --}}
                            <button type="submit" class="btn btn-primary me-2">Simpan Penulis</button> 
                            <a href="{{ route('authors.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                    
                </div>

                {{-- KONTEN TAB 2: FORM IMPOR EXCEL --}}
                <div class="tab-pane fade {{ $importFailed ? 'show active' : '' }}" id="nav-import" role="tabpanel" aria-labelledby="nav-import-tab">
                    
                    {{-- Tombol Download Template --}}
                    <div class="mb-3">
                        <p class="text-muted">Pastikan header kolom di Excel Anda bernama <strong>nama_penulis</strong>.</p>
                        <a href="{{ asset('storage/templates/template_penulis.xlsx') }}" 
                           class="btn btn-sm btn-outline-success" 
                           download>
                            <i class="fas fa-file-download"></i> Download Template Kosong
                        </a>
                    </div>
                    <hr>
                    
                    {{-- Form Upload --}}
                    <form action="{{ route('authors.import.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="author_file" class="form-label">Upload File Penulis (.xls, .xlsx)</label>
                            <input type="file" class="form-control @error('author_file') is-invalid @enderror" 
                                   id="author_file" name="author_file" required 
                                   accept=".xls,.xlsx">
                            @error('author_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success">Mulai Impor</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection