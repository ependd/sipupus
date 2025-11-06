<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUPUS — Pemeliharaan Sistem</title>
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
        .maintenance-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            padding: 50px 30px;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .icon {
            color: #2196f3;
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
    <div class="maintenance-container">
        <div class="mb-4">
            <i class="fas fa-tools fa-5x icon"></i>
        </div>
        <h1 class="fw-bold text-primary mb-3">Sistem Sedang Dalam Pemeliharaan</h1>
        <p class="text-muted mb-4">
            SIPUPUS sedang dalam proses pembaruan atau perbaikan untuk meningkatkan kualitas layanan.<br>
            Silakan kembali beberapa saat lagi.
        </p>

        <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="fas fa-rotate-right"></i> Coba Lagi
        </a>

        <footer class="mt-5 text-muted small">
            <p>SIPUPUS © {{ date('Y') }} — Sistem Informasi Pengelolaan Unit Perpustakaan Sekolah</p>
        </footer>
    </div>
</body>
</html>
