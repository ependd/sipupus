@extends('layoutes.main')

@section('content')
    <div class="container-fluid px-4">
        <!-- Judul dan Breadcrumb -->
        <h1 class="mt-4">Detail Data Anggota: {{ $student->nama }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('student.index') }}">Data Anggota</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>

        <div class="card mb-4">
            <!-- Header Card (Menggunakan warna primer/biru khas dashboard) -->
            <div class="card-header bg-primary text-white">
                <i class="fas fa-info-circle me-1"></i>
                Informasi Lengkap Anggota
            </div>
            
            <div class="card-body">
                <!-- Definition List (dl) untuk tampilan data berpasangan 2 kolom -->
                <dl class="row">
                    <!-- Bagian Data Dasar -->
                    <dt class="col-sm-3 text-secondary">NIS/NIP</dt>
                    <dd class="col-sm-9 font-weight-bold">{{ $student->nis }}</dd>

                    <dt class="col-sm-3 text-secondary">Nama Lengkap</dt>
                    <dd class="col-sm-9 font-weight-bold">{{ $student->nama }}</dd>

                    <dt class="col-sm-3 text-secondary">Kelas</dt>
                    <dd class="col-sm-9">{{ $student->kelas }}</dd>

                    <dt class="col-sm-3 text-secondary">Jenis Kelamin</dt>
                    <dd class="col-sm-9">{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>

                    <hr class="my-3">

                    <!-- Bagian Data Kontak dan Status -->
                    <dt class="col-sm-3 text-secondary">Email</dt>
                    <dd class="col-sm-9">{{ $student->email }}</dd>

                    <dt class="col-sm-3 text-secondary">Nomor Telepon</dt>
                    <dd class="col-sm-9">{{ $student->no_telp ?? '-' }}</dd>
                    
                    <dt class="col-sm-3 text-secondary">Status</dt>
                    <dd class="col-sm-9">
                        <!-- Menggunakan badge (label) dengan warna sesuai status -->
                        <span class="badge p-2 {{ $student->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                            {{ $student->status }}
                        </span>
                    </dd>
                    
                    <hr class="my-3">

                    <!-- Bagian Alamat dan Timestamps -->
                    <dt class="col-sm-3 text-secondary">Alamat</dt>
                    <dd class="col-sm-9">{{ $student->alamat }}</dd>

                    <dt class="col-sm-3 text-secondary">Tanggal Dibuat</dt>
                    <dd class="col-sm-9">{{ $student->created_at->format('d M Y H:i:s') }}</dd>

                    <dt class="col-sm-3 text-secondary">Terakhir Diperbarui</dt>
                    <dd class="col-sm-9">{{ $student->updated_at->format('d M Y H:i:s') }}</dd>
                </dl>
                
                <!-- Tombol Aksi -->
                <a href="{{ route('student.index') }}" class="btn btn-secondary mt-3">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Anggota
                </a>
            </div>
        </div>
    </div>
@endsection