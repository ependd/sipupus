@extends('layoutes.main') {{-- Sesuaikan dengan nama layout utama Anda --}}

{{-- Memuat Bootstrap secara eksternal HANYA JIKA TIDAK ADA DI layouts.main --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
{{-- Pastikan Anda juga memuat Font Awesome untuk ikon keranjang sampah --}}

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Daftar Kunjungan Buku Tamu</h1>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Pesan Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            {{-- Tombol untuk Form Tambah Data (Create) --}}
            <a href="{{ route('guest.create') }}" class="btn btn-sm btn-primary mb-2">Tambah Kunjungan</a>

            {{-- Filter Tanggal dan Status --}}
            <form action="{{ route('guest.index') }}" method="GET" class="form-inline">
                
                {{-- Filter Tanggal --}}
                <label for="tanggal" class="mr-2">Tanggal:</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control mr-3" value="{{ request('tanggal') }}">

                {{-- Filter Status (Member, Siswa, Tamu) --}}
                <label for="status" class="mr-2">Status:</label>
                <select name="status" id="status" class="form-control mr-3">
                    <option value="">Semua Status</option>
                    @php
                        $availableStatuses = ['Member', 'Siswa', 'Tamu'];
                        $currentStatus = request('status');
                    @endphp
                    @foreach ($availableStatuses as $status)
                        <option value="{{ $status }}" {{ $currentStatus == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-sm btn-secondary">Tampilkan</button>
                <a href="{{ route('guest.index') }}" class="btn btn-sm btn-outline-secondary ml-1">Reset</a>
            </form>
        </div>

        <div class="card-body">
            {{-- Tabel Data Buku Tamu --}}
            <table id="datatablesSimple" class="table table-bordered table-hover table-sm">
                <thead class="bg-primary text-white text-center">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th style="width: 80px;">NIS/NIP</th>
                        <th>Nama</th>
                        <th style="width: 70px;">Kelas/Jabatan</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 150px;">Tanggal Kunjungan</th>
                        <th style="width: 90px;">Jam</th>
                        <th style="width: 100px;">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    
                    @forelse ($guest as $kunjungan) 
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kunjungan->nis ?? '-' }}</td>
                        <td class="text-left">{{ $kunjungan->nama }}</td>
                        <td>{{ $kunjungan->kelas ?? 'Siswa' }}</td>
                        <td>
                            @php
                                $badgeClass = match($kunjungan->status) {
                                    'Member' => 'badge-success',
                                    'Siswa' => 'badge-info',
                                    'Tamu' => 'badge-secondary',
                                    default => 'badge-light'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $kunjungan->status }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d F Y') }}</td>
                        <td>{{ $kunjungan->jam }}</td>
                        <td class="text-nowrap">
                            {{-- Tombol HAPUS --}}
                            <button type="button" class="btn btn-sm btn-danger" title="Hapus" data-toggle="modal" data-target="#deleteModal{{ $kunjungan->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    {{-- Modal Konfirmasi Hapus Data Nyata --}}
                    <div class="modal fade" id="deleteModal{{ $kunjungan->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Konfirmasi Hapus Log Kunjungan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    Apakah Anda yakin ingin menghapus log kunjungan dari <strong>{{ $kunjungan->nama }}</strong> pada tanggal {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d F Y') }}?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    {{-- Form action menggunakan route guest.destroy dengan ID kunjungan --}}
                                    <form action="{{ route('guest.destroy', $kunjungan->id) }}" method="POST" style="display:inline;"> 
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Tidak ada data kunjungan buku tamu yang ditemukan.</td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection