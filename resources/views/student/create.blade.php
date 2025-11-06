@extends('layoutes.main')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Tambah Data Anggota</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Formulir Penambahan Data Anggota</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user-plus me-1"></i>
                Form Tambah Anggota
            </div>
            <div class="card-body">
                <form action="{{ route('student.store') }}" method="POST">
                    @csrf

                    {{-- NIS (Hanya Angka) --}}
                    <div class="form-group mb-3">
                        <label for="nis">NIS/NIP</label>
                        <input type="text" maxlength="10" 
                               class="form-control @error('nis') is-invalid @enderror"
                               id="nis" name="nis" value="{{ old('nis') }}"
                               inputmode="numeric" 
                               pattern="[0-9]*"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                               placeholder="Masukkan NIS/NIP (Maksimal 10 angka)">
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="form-group mb-3">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" maxlength="100" class="form-control @error('nama') is-invalid @enderror"
                               id="nama" name="nama" value="{{ old('nama') }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kelas --}}
                    <div class="form-group mb-3">
                        <label for="kelas">Kelas/Jabatan</label>
                        <select class="form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas">
                            <option value="">-- Pilih Kelas/Jabatan --</option>
                            @foreach (['Guru','Staf TU','7A','7B','7C','7D','7E','7F','7G','7H','7I','7J','7K',
                                            '8A','8B','8C','8D','8E','8F','8G','8H','8I','8J','8K',
                                            '9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $kelas)
                                <option value="{{ $kelas }}" {{ old('kelas') == $kelas ? 'selected' : '' }}>
                                    {{ $kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group mb-3">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select class="form-control @error('jenis_kelamin') is-invalid @enderror"
                                 id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nomor Telepon (Hanya Angka) --}}
                    <div class="form-group mb-3">
                        <label for="no_telp">Nomor Telepon</label>
                        <input type="text" maxlength="16" 
                               class="form-control @error('no_telp') is-invalid @enderror"
                               id="no_telp" name="no_telp" value="{{ old('no_telp') }}"
                               inputmode="numeric" 
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);"
                               placeholder="Masukkan Nomor Telepon (Tanpa Kode Negara)">
                        @error('no_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" maxlength="100" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group mb-3">
                        <label for="status">Status Anggota</label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="">-- Pilih Status --</option>
                            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Lulus" {{ old('status') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" maxlength="255"
                                     id="alamat" name="alamat">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <button type="submit" class="btn btn-primary mt-3">Simpan Data</button>
                    <a href="{{ route('student.index') }}" class="btn btn-secondary mt-3">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection