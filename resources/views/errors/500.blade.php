@include('errors.layout', [
    'code' => 500,
    'title' => 'Kesalahan Server',
    'message' => 'Terjadi kesalahan internal pada server. Silakan coba lagi nanti.',
    'icon' => '<i class="fas fa-server fa-4x text-danger"></i>'
])
