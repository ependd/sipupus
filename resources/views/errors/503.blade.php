@include('errors.layout', [
    'code' => 503,
    'title' => 'Layanan Tidak Tersedia',
    'message' => 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.',
    'icon' => '<i class="fas fa-tools fa-4x text-secondary"></i>'
])
