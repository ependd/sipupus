@include('errors.layout', [
    'code' => 401,
    'title' => 'Tidak Diizinkan',
    'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini. Silakan login terlebih dahulu.',
    'icon' => '<i class="fas fa-user-lock fa-4x text-danger"></i>'
])
