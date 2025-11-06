@include('errors.layout', [
    'code' => 403,
    'title' => 'Akses Dilarang',
    'message' => 'Anda tidak memiliki hak untuk mengakses halaman ini.',
    'icon' => '<i class="fas fa-ban fa-4x text-danger"></i>'
])
