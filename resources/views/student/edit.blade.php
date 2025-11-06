@extends('layoutes.main')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Data Anggota : {{ $student->nama }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('student.index') }}">Data Anggota</a></li>
            <li class="breadcrumb-item active">Edit Data</li>
        </ol>
 
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-edit me-1"></i>
                Formulir Edit Data Anggota
            </div>
            <div class="card-body">
                {{-- Route diarahkan ke student.update dengan parameter NIS --}}
                <form action="{{ route('student.update', $student->nis) }}" method="POST">
                    @csrf
                    @method('put') {{-- Digunakan untuk HTTP PUT/PATCH request --}}
                    
                    {{-- NIS (READONLY) --}}
                    <div class="form-group mb-3">
                        <label for="nis">NIS/NIP</label>
                        {{-- NIS adalah Primary Key dan tidak boleh diubah --}}
                        <input type="text" class="form-control" id="nis" name="nis" value="{{ $student->nis }}" readonly>
                    </div>

                    {{-- Nama Lengkap (EDITABLE) --}}
                    <div class="form-group mb-3">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" maxlength="30" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama', $student->nama) }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kelas (EDITABLE) --}}
                    <div class="form-group mb-3">
                        <label for="kelas">Kelas/Jabatan</label>
                        <select class="form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas">
                            <option value="">-- Pilih Kelas/Jabatan --</option>
                            @php
                                $currentKelas = old('kelas', $student->kelas);
                            @endphp
                            @foreach (['Guru','Staf TU','7A','7B','7C','7D','7E','7F','7G','7H','7I','7J','7K',
                                            '8A','8B','8C','8D','8E','8F','8G','8H','8I','8J','8K',
                                            '9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $kelas)
                                <option value="{{ $kelas }}" {{ $currentKelas == $kelas ? 'selected' : '' }}>
                                    {{ $kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin (DISABLED/READONLY) --}}
                    <div class="form-group mb-3">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        {{-- Disabled agar tidak bisa diedit --}}
                        <select class="form-control @error('jenis_kelamin') is-invalid @enderror"
                                 id="jenis_kelamin" name="jenis_kelamin" disabled>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            @php
                                $currentJK = old('jenis_kelamin', $student->jenis_kelamin);
                            @endphp
                            <option value="L" {{ $currentJK == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $currentJK == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        {{-- Hidden field untuk memastikan nilai tetap terkirim saat form disubmit --}}
                        <input type="hidden" name="jenis_kelamin" value="{{ $student->jenis_kelamin }}"> 
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nomor Telepon (EDITABLE) --}}
                    <div class="form-group mb-3">
                        <label for="no_telp">Nomor Telepon</label>
                        <input type="number" maxlength="16" class="form-control @error('no_telp') is-invalid @enderror"
                               id="no_telp" name="no_telp" value="{{ old('no_telp', $student->no_telp) }}"
                               inputmode="numeric" 
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);">
                        @error('no_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- Email (READONLY) --}}
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ $student->email }}" readonly>
                    </div>

                    {{-- Status (EDITABLE) --}}
                    <div class="form-group mb-3">
                        <label for="status">Status Anggota</label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="">-- Pilih Status --</option>
                            @php
                                $currentStatus = old('status', $student->status);
                            @endphp
                            <option value="Aktif" {{ $currentStatus == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Lulus" {{ $currentStatus == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat (EDITABLE) --}}
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" maxlength="255"
                                     id="alamat" name="alamat">{{ old('alamat', $student->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <button type="submit" class="btn btn-primary mt-4">Simpan Perubahan</button>
                    <a href="{{ route('student.index') }}" class="btn btn-secondary mt-4">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
