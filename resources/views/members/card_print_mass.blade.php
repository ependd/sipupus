<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Massal</title>
    <style>
        /* CSS Dasar dan Styling Hitam Putih */
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; font-size: 12px; }
        
        .card-container { 
            width: 300px;
            height: 180px; 
            padding: 10px; 
            border: 1px solid #000; /* Border Hitam */
            border-radius: 5px; 
            box-sizing: border-box;
            /* PENTING untuk cetak massal */
            page-break-after: always; 
            page-break-inside: avoid;
            
            /* Tampilan Layar */
            margin: 10px; 
            display: inline-block;
            float: none; /* Nonaktifkan float untuk display layar agar terlihat rapi */
        }
        
        .header { 
            background-color: #f0f0f0; /* Abu-abu terang */
            color: #333; 
            padding: 5px; 
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin: -10px -10px 10px -10px; 
            border-radius: 4px 4px 0 0; 
            border-bottom: 1px solid #ccc;
        }
        .data { float: left; width: 60%; font-size: 11px; text-align: left; }
        .data p { margin: 2px 0; line-height: 1.2; }
        
        /* QR AREA */
        .qr-area { float: right; width: 35%; text-align: center; margin-top: 5px; }
        .qr-area svg { width: 100px; height: auto; } /* Kontrol ukuran QR */
        
        .clearfix::after { content: ""; clear: both; display: table; }
        
        /* CSS yang akan dijalankan saat print */
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 0; }
            
            .card-container { 
                margin: 0; 
                width: 100%; /* Memaksa kartu menggunakan lebar penuh halaman cetak */
                float: none; 
                border: 1px solid #000;
            }
            /* Menghapus pemisah halaman pada kartu terakhir */
            .card-container:last-child {
                page-break-after: auto; 
            }
        }
    </style>
</head>
<body>
    @foreach ($cards as $card)
        <div class="card-container clearfix">
            <div class="header">SIPUPUS Member Card</div>
            <div class="data">
                <p><strong>Nama:</strong> {{ $card['member']->nama }}</p>
                <p><strong>NIS/NIP:</strong> {{ $card['member']->nis }}</p>
                
                {{-- MENGGUNAKAN NILAI YANG SUDAH DIOLAH DI CONTROLLER --}}
                <p><strong>Unit/Jabatan:</strong> {{ $card['unitJabatan'] }}</p> 
                
                <p><strong>Status:</strong> {{ $card['member']->status }}</p>
            </div>
            <div class="qr-area">
                {!! $card['qrcode'] !!} 
                <p style="font-size: 8px; margin-top: 3px;">Kode Scan</p>
            </div>
        </div>
    @endforeach
    
    {{-- Tombol Cetak Kartu yang selalu di tengah bawah --}}
    <div class="no-print" style="
        position: fixed; 
        bottom: 20px; 
        left: 50%; 
        transform: translateX(-50%); 
        padding: 10px 20px; 
        background: white; 
        border: 1px solid #ccc;
        border-radius: 5px;
        z-index: 1000;
    ">
        <button onclick="window.print()" style="padding: 10px 20px;">Cetak Kartu</button>
    </div>
    
    <script>
        // Opsional: Untuk memicu dialog cetak secara otomatis saat halaman dimuat
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>