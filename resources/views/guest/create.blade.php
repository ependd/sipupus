@extends('layoutes.main')

@section('content')
<style>
    #reader {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }
    #reader video {
        width: 100%;
        border: 2px solid #007bff;
        border-radius: 8px;
    }
    .scanner-controls {
        text-align: center;
        margin-top: 10px;
    }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4">Buku Tamu (Check-In)</h1>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            {{-- Navigasi Tab --}}
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="nav-scan-tab" data-bs-toggle="tab" data-bs-target="#nav-scan" 
                            type="button" role="tab" aria-controls="nav-scan" aria-selected="true">
                        <i class="fas fa-camera"></i> Scan QR Code
                    </button>
                    <button class="nav-link" id="nav-manual-tab" data-bs-toggle="tab" data-bs-target="#nav-manual" 
                            type="button" role="tab" aria-controls="nav-manual" aria-selected="false">
                        <i class="fas fa-keyboard"></i> Input Manual
                    </button>
                </div>
            </nav>
        </div>
        
        <div class="card-body">
            <div class="tab-content" id="nav-tabContent">
                
                {{-- TAB 1: SCAN QR CODE --}}
                <div class="tab-pane fade show active" id="nav-scan" role="tabpanel" aria-labelledby="nav-scan-tab">
                    
                    <div class="text-center mb-3">
                        <button type="button" class="btn btn-primary btn-lg" id="start-scan-btn">
                            <i class="fas fa-camera"></i> Mulai Scan
                        </button>
                        <button type="button" class="btn btn-danger btn-lg" id="stop-scan-btn" style="display: none;">
                            <i class="fas fa-stop"></i> Stop Scan
                        </button>
                    </div>

                    {{-- Container untuk Kamera --}}
                    <div id="reader" style="display: none;"></div>
                    
                    <div class="alert alert-info mt-3" id="scan-info">
                        <i class="fas fa-info-circle"></i> Klik tombol "Mulai Scan" untuk mengaktifkan kamera dan scan QR Code member.
                    </div>

                    {{-- Form Hidden untuk Auto Submit setelah scan --}}
                    <form action="{{ route('guest.store') }}" method="POST" id="scan-form" style="display: none;">
                        @csrf
                        <input type="hidden" name="nis" id="scan-nis">
                        <input type="hidden" name="nama" id="scan-nama">
                        <input type="hidden" name="kelas" id="scan-kelas">
                        <input type="hidden" name="status" id="scan-status" value="Member">
                    </form>
                    
                </div>

                {{-- TAB 2: INPUT MANUAL --}}
                <div class="tab-pane fade" id="nav-manual" role="tabpanel" aria-labelledby="nav-manual-tab">
                    
                    <form action="{{ route('guest.store') }}" method="POST" id="guest-form">
                        @csrf
                        
                        {{-- Input NIS/NIP --}}
                        <div class="mb-3">
                            <label for="nis" class="form-label">NIS / NIP (Opsional)</label>
                            <input type="text" class="form-control" id="nis" name="nis" 
                                   placeholder="Ketik NIS/NIP jika member">
                            <div id="nis-help" class="form-text text-muted">Kosongkan jika tamu eksternal</div>
                        </div>

                        {{-- Input Nama --}}
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pengunjung <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" required 
                                   value="{{ old('nama') }}" placeholder="Masukkan nama lengkap">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Input Status (Hidden / Controlled by JS) --}}
                        <input type="hidden" name="status" id="status" value="Tamu">
                        
                        {{-- Input Kelas/Jabatan/Unit --}}
                        <div class="mb-3">
                            <label for="kelas-input" class="form-label">Unit / Jabatan / Kelas <span class="text-danger">*</span></label>
                            
                            {{-- Dropdown untuk Siswa Manual (NIS tidak ditemukan) --}}
                            <select class="form-select @error('kelas') is-invalid @enderror" id="unit-jabatan-select" name="kelas" required style="display: none;">
                                <option value="">-- Pilih --</option>
                                <option value="Guru">Guru</option>
                                <option value="Staf TU">Staf TU</option>
                                @php
                                    $grades = ['7', '8', '9'];
                                    $classes = range('A', 'K');
                                @endphp
                                @foreach ($grades as $grade)
                                    @foreach ($classes as $class)
                                        <option value="{{ $grade }}{{ $class }}">{{ $grade }}{{ $class }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                            
                            {{-- Input Text Readonly untuk Tamu dan Member --}}
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror" id="kelas-readonly" name="kelas" value="Tamu" readonly required>
                            
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol Simpan dan Kembali --}}
                        <div class="d-flex mt-4"> 
                            <button type="submit" class="btn btn-success me-2">
                                <i class="fas fa-save"></i> Simpan Kunjungan
                            </button>
                            <a href="{{ route('guest.index') }}" class="btn btn-secondary">
                               Kembali
                            </a>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Include Html5-QRCode Library --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
$(document).ready(function() {
    let html5QrCode = null;
    let isScanning = false;
    const getMemberUrl = "{{ route('guest.getMember') }}"; 

    // Fungsi untuk memformat nama ke Proper Case
    function formatName(value) {
        let cleanedValue = value.replace(/[^a-zA-Z\s.,]/g, '');
        return cleanedValue.replace(/\w\S*/g, function(txt) {
            return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
        });
    }

    // Mulai Scan QR Code
    $('#start-scan-btn').on('click', function() {
        if (isScanning) return;
        
        $('#reader').show();
        $('#start-scan-btn').hide();
        $('#stop-scan-btn').show();
        $('#scan-info').html('<i class="fas fa-spinner fa-spin"></i> Menginisialisasi kamera...').removeClass('alert-info alert-success alert-danger').addClass('alert-warning');
        
        html5QrCode = new Html5Qrcode("reader");
        
        html5QrCode.start(
            { facingMode: "environment" }, // Gunakan kamera belakang (mobile) atau default (PC)
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            onScanSuccess,
            onScanFailure
        ).then(() => {
            isScanning = true;
            $('#scan-info').html('<i class="fas fa-camera"></i> Kamera aktif. Arahkan QR Code ke kamera.').removeClass('alert-warning alert-danger').addClass('alert-info');
        }).catch(err => {
            console.error('Error starting scanner:', err);
            $('#scan-info').html('<i class="fas fa-exclamation-triangle"></i> Gagal mengakses kamera: ' + err).removeClass('alert-info alert-warning').addClass('alert-danger');
            $('#reader').hide();
            $('#start-scan-btn').show();
            $('#stop-scan-btn').hide();
        });
    });

    // Stop Scan QR Code
    $('#stop-scan-btn').on('click', function() {
        stopScanning();
    });

    function stopScanning() {
        if (html5QrCode && isScanning) {
            html5QrCode.stop().then(() => {
                isScanning = false;
                $('#reader').hide();
                $('#start-scan-btn').show();
                $('#stop-scan-btn').hide();
                $('#scan-info').html('<i class="fas fa-info-circle"></i> Scanner dihentikan. Klik "Mulai Scan" untuk scan lagi.').removeClass('alert-warning alert-danger alert-success').addClass('alert-info');
            }).catch(err => {
                console.error('Error stopping scanner:', err);
            });
        }
    }

    // Callback saat QR Code berhasil terbaca
    function onScanSuccess(decodedText, decodedResult) {
        console.log('QR Code detected:', decodedText);
        
        // Stop scanner
        stopScanning();
        
        $('#scan-info').html('<i class="fas fa-spinner fa-spin"></i> QR Code terdeteksi: ' + decodedText + '. Mencari data member...').removeClass('alert-info alert-danger').addClass('alert-warning');
        
        // Ambil data member dari server
        $.ajax({
            url: getMemberUrl,
            method: 'GET',
            data: { identity_code: decodedText },
            dataType: 'json',
            success: function(response) {
                if (response && response.status === 'success') {
                    // Data member ditemukan
                    $('#scan-info').html('<i class="fas fa-check-circle"></i> Member ditemukan: <strong>' + response.nama + '</strong>. Menyimpan check-in...').removeClass('alert-warning alert-danger').addClass('alert-success');
                    
                    // Isi form hidden
                    $('#scan-nis').val(response.nis);
                    $('#scan-nama').val(response.nama);
                    $('#scan-kelas').val(response.unit_jabatan);
                    $('#scan-status').val('Member');
                    
                    // Auto submit setelah 1 detik
                    setTimeout(function() {
                        $('#scan-form').submit();
                    }, 1000);
                } else {
                    // Data tidak ditemukan
                    $('#scan-info').html('<i class="fas fa-exclamation-triangle"></i> NIS/NIP <strong>' + decodedText + '</strong> tidak ditemukan. Silakan gunakan Input Manual.').removeClass('alert-warning alert-success').addClass('alert-danger');
                }
            },
            error: function() {
                $('#scan-info').html('<i class="fas fa-exclamation-triangle"></i> Gagal mencari data member. Silakan coba lagi atau gunakan Input Manual.').removeClass('alert-warning alert-success').addClass('alert-danger');
            }
        });
    }

    // Callback saat QR Code gagal terbaca (tidak perlu ditampilkan)
    function onScanFailure(error) {
        // Suppress error messages while scanning
    }

    // Event listener untuk tab - stop scanning ketika pindah tab
    $('#nav-manual-tab').on('click', function() {
        stopScanning();
    });

    // ===================================================
    // MANUAL INPUT MODE
    // ===================================================
    const nisInput = $('#nis');
    const namaInput = $('#nama');
    const unitJabatanSelect = $('#unit-jabatan-select');
    const kelasReadonly = $('#kelas-readonly');
    const statusInput = $('#status');

    // Format nama saat input manual
    namaInput.on('input', function() {
        let cleanValue = formatName(namaInput.val());
        namaInput.val(cleanValue);
    });

    // Fungsi untuk set mode Tamu (NIS kosong)
    function setTamuMode() {
        namaInput.prop('readonly', false);
        unitJabatanSelect.hide().prop('disabled', true);
        kelasReadonly.show().val('Tamu').prop('disabled', false);
        statusInput.val('Tamu');
        $('#nis-help').text('Kosongkan jika tamu eksternal').removeClass('text-success text-danger').addClass('text-muted');
    }

    // Fungsi untuk set mode Manual (NIS diisi tapi tidak ketemu)
    function setManualMode() {
        namaInput.prop('readonly', false);
        unitJabatanSelect.show().prop('disabled', false).val('');
        kelasReadonly.hide().prop('disabled', true);
        statusInput.val('Siswa');
        $('#nis-help').html('<i class="fas fa-exclamation-triangle"></i> NIS/NIP tidak ditemukan. Isi data manual.').removeClass('text-muted text-success').addClass('text-danger');
    }

    // Fungsi untuk set mode Member (NIS ditemukan)
    function setMemberMode(data) {
        namaInput.val(data.nama).prop('readonly', true);
        unitJabatanSelect.hide().prop('disabled', true);
        kelasReadonly.show().val(data.unit_jabatan).prop('disabled', false);
        statusInput.val('Member');
        $('#nis-help').html('<i class="fas fa-check-circle"></i> Member ditemukan: <strong>' + data.nama + '</strong>').removeClass('text-muted text-danger').addClass('text-success');
    }

    // Update status berdasarkan pilihan kelas/jabatan (untuk mode manual)
    unitJabatanSelect.on('change', function() {
        const selectedValue = $(this).val();
        
        if (selectedValue === 'Guru' || selectedValue === 'Staf TU') {
            statusInput.val('Siswa');
        } else if (selectedValue.match(/^[789][A-K]$/)) {
            statusInput.val('Siswa');
        } else {
            statusInput.val('Siswa');
        }
    });

    // Auto-detect member saat mengetik NIS
    let ajaxRequest = null;
    nisInput.on('input', function() {
        const identityCode = nisInput.val().trim();
        
        if (ajaxRequest) {
            ajaxRequest.abort();
        }

        if (identityCode.length === 0) {
            // Mode Tamu: NIS kosong
            setTamuMode();
            return;
        }

        if (identityCode.length >= 5) {
            $('#nis-help').text('Mencari data member...').removeClass('text-success text-danger').addClass('text-muted');
            
            ajaxRequest = $.ajax({
                url: getMemberUrl,
                method: 'GET',
                data: { identity_code: identityCode },
                dataType: 'json',
                success: function(response) {
                    if (response && response.status === 'success') {
                        // Mode Member: Data ditemukan
                        setMemberMode(response);
                    } else {
                        // Mode Manual: Data tidak ditemukan
                        setManualMode();
                    }
                },
                error: function() {
                    // Mode Manual: Error saat cari data
                    setManualMode();
                }
            });
        } else {
            // Sedang mengetik tapi belum cukup panjang
            $('#nis-help').text('Ketik minimal 5 karakter...').removeClass('text-success text-danger').addClass('text-muted');
        }
    });

    // Inisialisasi: Set mode Tamu sebagai default
    setTamuMode();
});
</script>
@endsection