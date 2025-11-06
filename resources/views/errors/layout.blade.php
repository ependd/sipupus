<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kesalahan Sistem' }} | SIPUPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v6.3.0/css/all.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .error-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            padding: 50px 30px;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .error-code {
            font-size: 6rem;
            font-weight: 700;
            color: #2196f3;
        }
        .error-message {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #2196f3;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1976d2;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="mb-3">
            {!! $icon ?? '<i class="fas fa-exclamation-triangle fa-4x text-warning"></i>' !!}
        </div>

        <h1 class="error-code">{{ $code ?? 'Error' }}</h1>
        <h3 class="fw-bold text-primary mb-3">{{ $title ?? 'Terjadi Kesalahan' }}</h3>
        <p class="error-message">{!! $message ?? 'Terjadi kesalahan pada sistem.' !!}</p>

        <div class="mt-4">
            <a href="{{ url('/') }}" class="btn btn-primary">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
        </div>

        <footer class="mt-5 text-muted small">
            <p>SIPUPUS © {{ date('Y') }} — Sistem Informasi Pengelolaan Unit Perpustakaan Sekolah</p>
        </footer>
    </div>
</body>
</html>
