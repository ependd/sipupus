@extends('layoutes.main')

{{-- 1. TAMBAHKAN CSS CROPPER DI ATAS KONTEN --}}
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<style>
    /* Style untuk preview */
    #image-preview-container {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #ddd;
        margin: 0 auto;
    }
    #image-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    /* Area Cropping di Modal */
    .img-container {
        max-height: 400px; /* Batasi tinggi modal */
    }
    .img-container img {
        max-width: 100%;
    }
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4">Pengaturan profil</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Foto Profil Anda</li>
    </ol>

    {{-- Pesan Sukses --}}
    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Foto profil berhasil diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-camera"></i> Upload Foto Profil
        </div>
        <div class="card-body">
            
            {{-- Form utama --}}
            <form id="profile-form" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('patch')
                
                {{-- 1. Tampilan Preview Foto --}}
                <div class="mb-3 text-center">
                    <div id="image-preview-container">
                        @if (Auth::user()->profile_picture_path)
                            <img id="image-preview" src="{{ asset('storage/' . Auth::user()->profile_picture_path) }}" alt="Foto Profil">
                        @else
                            <img id="image-preview" src="https://via.placeholder.com/150" alt="Default Profile">
                        @endif
                    </div>
                </div>

                {{-- 2. Tombol Pemicu Input File --}}
                <div class="mb-3 text-center">
                    <label for="profile_picture" class="btn btn-outline-primary">
                        Pilih Gambar...
                    </label>
                    {{-- Input file yang disembunyikan --}}
                    <input type="file" id="profile_picture" name="profile_picture" class="d-none" accept="image/*">
                </div>
                
                {{-- 3. Input Tersembunyi untuk Data Base64 --}}
                {{-- Ini yang akan dikirim ke Controller --}}
                <input type="hidden" name="image_base64" id="image_base64">
                
                <div class="d-flex align-items-center gap-4 mt-4">
                    <button type="submit" id="submit-button" class="btn btn-primary">Simpan Foto</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
            
        </div>
    </div>
</div>

{{-- MODAL UNTUK CROPPER --}}
<div class="modal fade" id="cropperModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Potong Gambar (Geser & Zoom)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="img-container">
            <img id="image-to-crop" src="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="crop-button">Potong dan Terapkan</button>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
{{-- 1. Muat Library Cropper.js (dijalankan setelah jQuery) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<script>
$(document).ready(function () {
    let cropper;
    const modal = new bootstrap.Modal(document.getElementById('cropperModal'));
    const image = document.getElementById('image-to-crop');
    const fileInput = $('#profile_picture');
    const preview = $('#image-preview');
    const hiddenInput = $('#image_base64');
    const form = $('#profile-form');

    // 1. Saat file dipilih (input file di-trigger)
    fileInput.on('change', function (e) {
        let files = e.target.files;
        if (files && files.length > 0) {
            let reader = new FileReader();
            reader.onload = function (e) {
                // Set gambar di modal dan tampilkan modal
                image.src = e.target.result;
                modal.show();
            };
            reader.readAsDataURL(files[0]);
        }
        // Reset input file agar 'change' terpicu lagi jika file yang sama dipilih
        $(this).val('');
    });

    // 2. Saat modal cropper muncul
    $('#cropperModal').on('shown.bs.modal', function () {
        // Hancurkan cropper lama (jika ada)
        if (cropper) {
            cropper.destroy();
        }
        // Inisialisasi Cropper.js
        cropper = new Cropper(image, {
            aspectRatio: 1 / 1, // 1:1 (Persegi)
            viewMode: 1,
            dragMode: 'move', // 'geser'
            guides: true,
            zoomable: true, // 'zoom in/out'
            cropBoxResizable: false,
            background: false,
        });
    });

    // 3. Saat tombol "Potong dan Terapkan" diklik
    $('#crop-button').on('click', function () {
        // Dapatkan hasil crop (kanvas)
        let canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
        });

        // Ubah kanvas menjadi data Base64
        let base64data = canvas.toDataURL('image/png');
        
        // Set preview di halaman utama
        preview.attr('src', base64data);
        
        // Masukkan data Base64 ke input tersembunyi
        hiddenInput.val(base64data);
        
        // Tutup modal
        modal.hide();
    });

    // 4. Saat form di-submit (Otomatis mengirim data Base64)
    form.on('submit', function() {
        $('#submit-button').prop('disabled', true).text('Menyimpan...');
    });
});
</script>
@endsection