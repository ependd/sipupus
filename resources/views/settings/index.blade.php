@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Pengaturan Perpustakaan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Atur Durasi Peminjaman dan Denda</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">Form Pengaturan</div>
        <div class="card-body">
            <form action="{{ route('settings.store') }}" method="POST">
                @csrf
                
                <h5>Pengaturan Peminjaman</h5>
                <div class="mb-3">
                    <label for="loan_duration" class="form-label">Durasi Peminjaman Standar (Hari)</label>
                    <input type="number" class="form-control @error('loan_duration') is-invalid @enderror" 
                           id="loan_duration" name="loan_duration" 
                           value="{{ old('loan_duration', $loanDuration) }}" required>
                    <div class="form-text">Berapa hari maksimal buku boleh dipinjam.</div>
                </div>

                <div class="mb-3">
                    <label for="fine_per_day" class="form-label">Denda Keterlambatan (Rp per Hari)</label>
                    <input type="number" class="form-control @error('fine_per_day') is-invalid @enderror" 
                           id="fine_per_day" name="fine_per_day" 
                           value="{{ old('fine_per_day', $finePerDay) }}" required>
                    <div class="form-text">Besaran denda jika buku dikembalikan melewati jatuh tempo.</div>
                </div>

                <div class="d-flex mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
