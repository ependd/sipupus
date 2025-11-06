@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Data Buku</a></li>
        <li class="breadcrumb-item active">Tambah Buku</li>
    </ol>

    {{-- Tampilkan Error Validasi (Impor atau Manual) --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong><br>
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tentukan tab mana yang harus aktif (jika impor gagal, aktifkan tab impor) --}}
    @php
        $importFailed = $errors->has('file') || session('error');
    @endphp

    {{-- KARTU UTAMA (GABUNGAN) --}}
    <div class="card mb-4">
        <div class="card-header">
            {{-- Navigasi Tab --}}
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    
                    {{-- Tombol Tab 1: Manual --}}
                    <button class="nav-link {{ !$importFailed ? 'active' : '' }}" 
                            id="nav-manual-tab" data-bs-toggle="tab" data-bs-target="#nav-manual" 
                            type="button" role="tab" aria-controls="nav-manual" aria-selected="{{ !$importFailed ? 'true' : 'false' }}">
                        Form Tambah Buku (Manual)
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
                    
                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- ISBN --}}
                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                            <input type="text" name="isbn" id="isbn" class="form-control @error('isbn') is-invalid @enderror" value="{{ old('isbn') }}" required>
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Judul --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pengarang --}}
                        <div class="mb-3">
                            <label for="author_id" class="form-label">Pengarang <span class="text-danger">*</span></label>
                            <select name="author_id" id="author_id" class="form-select @error('author_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Pengarang --</option>
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('author_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Penerbit --}}
                        <div class="mb-3">
                            <label for="publisher_id" class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <select name="publisher_id" id="publisher_id" class="form-select @error('publisher_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Penerbit --</option>
                                @foreach ($publishers as $publisher)
                                    <option value="{{ $publisher->id }}" {{ old('publisher_id') == $publisher->id ? 'selected' : '' }}>
                                        {{ $publisher->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('publisher_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tahun Terbit --}}
                        <div class="mb-3">
                            <label for="published_year" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" name="published_year" id="published_year" class="form-control @error('published_year') is-invalid @enderror" value="{{ old('published_year') }}" required>
                            @error('published_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Harga --}}
                        <div class="mb-3">
                            <label for="price" class="form-label">Harga Buku (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" step="0.01" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Stok --}}
                        <div class="mb-3">
                            <label for="stock" class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock') }}" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Lokasi Rak --}}
                        <div class="mb-3">
                            <label for="shelf_location" class="form-label">Lokasi Rak</label>
                            <input type="text" name="shelf_location" id="shelf_location" class="form-control @error('shelf_location') is-invalid @enderror" value="{{ old('shelf_location') }}">
                            @error('shelf_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Upload Cover --}}
                        <div class="mb-3">
                            <label for="cover" class="form-label">Cover Buku</label>
                            <input type="file" name="cover" id="cover" class="form-control @error('cover') is-invalid @enderror">
                            @error('cover')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol Simpan dan Batal --}}
                        <div class="d-flex mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Buku</button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                    
                </div>

                {{-- KONTEN TAB 2: FORM IMPOR EXCEL --}}
                <div class="tab-pane fade {{ $importFailed ? 'show active' : '' }}" id="nav-import" role="tabpanel" aria-labelledby="nav-import-tab">
                    
                    {{-- Tombol Download Template --}}
                    <div class="mb-3">
                        <p class="text-muted">Pastikan header di Excel Anda: <strong>isbn, title, author_name, publisher_name, category_name, published_year, stock, price, shelf_location</strong></p>
                        
                        {{-- Ganti path 'storage/templates/...' sesuai kebutuhan Anda --}}
                        <a href="{{ asset('storage/templates/template_buku.xlsx') }}" 
                           class="btn btn-sm btn-outline-success" 
                           download>
                            <i class="fas fa-file-download"></i> Download Template Kosong
                        </a>
                    </div>
                    <hr>
                    
                    {{-- Form Upload --}}
                    <form action="{{ route('books.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="file" class="form-label">Upload File Buku (.xls, .xlsx)</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                   id="file" name="file" required 
                                   accept=".xls,.xlsx">
                            @error('file')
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