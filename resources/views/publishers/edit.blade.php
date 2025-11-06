@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Penerbit</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('publishers.index') }}">Penerbit</a></li>
        <li class="breadcrumb-item active">Edit Penerbit</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">Form Edit Penerbit</div>
        <div class="card-body">
            <form action="{{ route('publishers.update', $publisher->id) }}" method="POST">
                @csrf
                @method('PUT') 
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Penerbit</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $publisher->name) }}" required maxlength="255" autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex mt-4">
                    <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                    <a href="{{ route('publishers.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection