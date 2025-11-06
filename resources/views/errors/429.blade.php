@include('errors.layout', [
    'code' => 429,
    'title' => 'Terlalu Banyak Permintaan',
    'message' => 'Anda mengirim terlalu banyak permintaan dalam waktu singkat. Silakan tunggu beberapa saat.',
    'icon' => '<i class="fas fa-tachometer-alt fa-4x text-info"></i>'
])
