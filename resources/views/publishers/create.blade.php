@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Penerbit</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('publishers.index') }}">Penerbit</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    {{-- Tampilkan Error Validasi Impor --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal Impor!</strong><br>
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @php
        $importFailed = $errors->has('publisher_file') || session('error');
    @endphp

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
                        Form Tambah Penerbit (Manual)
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
                    
                    <form action="{{ route('publishers.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Penerbit</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required maxlength="255" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Penerbit</button> 
                            <a href="{{ route('publishers.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                    
                </div>

                {{-- KONTEN TAB 2: FORM IMPOR EXCEL --}}
                <div class="tab-pane fade {{ $importFailed ? 'show active' : '' }}" id="nav-import" role="tabpanel" aria-labelledby="nav-import-tab">
                    
                    {{-- Tombol Download Template --}}
                    <div class="mb-3">
                        <p class="text-muted">Pastikan header kolom di Excel Anda bernama <strong>nama_penerbit</strong>.</p>
                        
                        {{-- Ganti path 'storage/templates/...' sesuai kebutuhan Anda --}}
                        <a href="{{ asset('storage/templates/template_penerbit.xlsx') }}" 
                           class="btn btn-sm btn-outline-success" 
                           download>
                            <i class="fas fa-file-download"></i> Download Template Kosong
                        </a>
                    </div>
                    <hr>
                    
                    {{-- Form Upload --}}
                    <form action="{{ route('publishers.import.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="publisher_file" class="form-label">Upload File Penerbit (.xls, .xlsx)</label>
                            <input type="file" class="form-control @error('publisher_file') is-invalid @enderror" 
                                   id="publisher_file" name="publisher_file" required 
                                   accept=".xls,.xlsx">
                            @error('publisher_file')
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