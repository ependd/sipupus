<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota {{ $member->nis }}</title>
    <style>
        /* Gaya Kartu Satuan (DIHILANGKAN WARNA BIRU & DISEMPITKAN) */
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; font-size: 12px; }
        .card-container { 
            width: 300px; /* Lebar Kartu */
            height: 180px; /* Tinggi Kartu */
            padding: 10px; 
            border: 1px solid #000; /* Border Hitam */
            border-radius: 5px;
            box-sizing: border-box;
            page-break-inside: avoid;
            margin: 20px auto; /* Margin untuk tampilan layar */
        }
        .header { 
            /* HEADER DIBUAT HITAM PUTIH */
            background-color: #f0f0f0; 
            color: #333; 
            padding: 5px; 
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin: -10px -10px 10px -10px; 
            border-radius: 5px 5px 0 0;
            border-bottom: 1px solid #ccc;
        }
        .data { float: left; width: 60%; text-align: left; }
        .data p { margin: 2px 0; line-height: 1.3; }
        
        /* QR AREA DISEMPITKAN AGAR TIDAK KELUAR BATAS */
        .qr-area { 
            float: right; 
            width: 35%; /* Dibatasi 35% */
            text-align: center; 
            margin-top: 5px; 
        }
        /* Style untuk gambar QR Code agar pas di area sempit */
        .qr-area svg {
            width: 100px; /* Lebar QR Code maksimal 100px */
            height: auto;
        }
        .clearfix::after { content: ""; clear: both; display: table; }
        
        /* CSS untuk Mencetak */
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 0; }
            .card-container { 
                margin: 0; 
                border: 1px solid #000; /* Border tegas saat dicetak */
            }
        }
    </style>
    <script>
        // Fungsi untuk langsung memicu dialog cetak setelah loading
        window.onload = function() {
            window.print();
        }
    </script>
</head>
<body>
    <div class="card-container clearfix">
        <div class="header">
            SIPUPUS Member Card
        </div>
        
        <div class="data">
            <p><strong>Nama:</strong> {{ $member->nama }}</p>
            <p><strong>NIS/NIP:</strong> {{ $member->nis }}</p>
            {{-- UBAH BARIS INI --}}
            <p><strong>Unit/Jabatan:</strong> {{ $unitJabatan }}</p>
            <p><strong>Status:</strong> {{ $member->status }}</p>
        </div>
        
        <div class="qr-area">
            {{-- QR Code di-inject di sini oleh Controller --}}
            {!! $qrcode !!} 
            <p style="font-size: 8px; margin-top: 5px;">Kode Scan</p>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px;">Cetak Kartu</button>
    </div>
</body>
</html>