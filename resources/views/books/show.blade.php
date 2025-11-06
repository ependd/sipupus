@extends('layoutes.main')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Data Buku</a></li>
        <li class="breadcrumb-item active">Detail Buku</li>
    </ol>

    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <i class="fas fa-book-open me-1"></i> Informasi Buku
        </div>
        <div class="card-body">
            <div class="row">
                {{-- Cover Buku --}}
                <div class="col-md-4 text-center">
                    @if ($book->cover)
                        <img src="{{ asset('uploads/covers/'.$book->cover) }}" 
                             alt="{{ $book->title }}" 
                             class="img-fluid rounded shadow-sm mb-3"
                             style="max-height: 350px;">
                    @else
                        <div class="border rounded p-5 text-muted bg-light">
                            <i class="fas fa-image fa-3x"></i><br>
                            <small>Tidak ada cover</small>
                        </div>
                    @endif
                </div>

                {{-- Detail Buku --}}
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tr>
                            <th width="180px">Judul</th>
                            <td>: {{ $book->title }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>: {{ $book->category->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Pengarang</th>
                            <td>: {{ $book->author->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>: {{ $book->publisher->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>: {{ $book->published_year }}</td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>: Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Stok</th>
                            <td>: {{ $book->stock }}</td>
                        </tr>
                        <tr>
                            <th>Lokasi Rak</th>
                            <td>: {{ $book->shelf_location ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                : <span class="badge {{ $book->status == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $book->status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>ISBN</th>
                            <td>: {{ $book->isbn }}</td>
                        </tr>
                    </table>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('books.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning text-white me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
