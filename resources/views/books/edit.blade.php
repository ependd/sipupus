@extends('layoutes.main')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Data Buku</a></li>
        <li class="breadcrumb-item active">Edit Buku</li>
    </ol>

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-edit me-1"></i> Form Edit Buku
        </div>
        <div class="card-body">
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ISBN --}}
                <div class="mb-3">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror" 
                           value="{{ old('isbn', $book->isbn) }}" required>
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $book->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pengarang --}}
                <div class="mb-3">
                    <label class="form-label">Pengarang</label>
                    <select name="author_id" class="form-select @error('author_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Pengarang --</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ $author->id == old('author_id', $book->author_id) ? 'selected' : '' }}>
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
                    <label class="form-label">Penerbit</label>
                    <select name="publisher_id" class="form-select @error('publisher_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach ($publishers as $publisher)
                            <option value="{{ $publisher->id }}" {{ $publisher->id == old('publisher_id', $book->publisher_id) ? 'selected' : '' }}>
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
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $category->id == old('category_id', $book->category_id) ? 'selected' : '' }}>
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
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="published_year" class="form-control @error('published_year') is-invalid @enderror"
                           value="{{ old('published_year', $book->published_year) }}" required>
                    @error('published_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label">Harga Buku (Rp)</label>
                    <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', $book->price) }}" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                           value="{{ old('stock', $book->stock) }}" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Lokasi Rak --}}
                <div class="mb-3">
                    <label class="form-label">Lokasi Rak</label>
                    <input type="text" name="shelf_location" class="form-control"
                           value="{{ old('shelf_location', $book->shelf_location) }}">
                </div>

                {{-- Cover Buku --}}
                <div class="mb-3">
                    <label class="form-label">Cover Buku</label><br>
                    @if ($book->cover)
                        <img src="{{ asset('uploads/covers/'.$book->cover) }}" width="80" class="mb-2 rounded">
                    @endif
                    <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror">
                    @error('cover')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning text-white">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
