@extends('layoutes.main')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4">Syarat dan Ketentuan Penggunaan SIPUPUS</h1>

    <div class="card shadow-sm p-4">
        <h5>1. Pengantar</h5>
        <p>
            Sistem Informasi Pengelolaan Unit Perpustakaan Sekolah (SIPUPUS) merupakan aplikasi internal 
            yang digunakan untuk membantu kegiatan administrasi dan layanan perpustakaan di lingkungan sekolah.
            Dengan menggunakan aplikasi ini, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh
            syarat serta ketentuan yang tercantum di bawah ini.
        </p>

        <h5 class="mt-4">2. Hak Akses dan Penggunaan</h5>
        <p>
            Aplikasi SIPUPUS hanya boleh digunakan oleh pihak yang memiliki otorisasi, yaitu ketua perpustakaan dan staf perpustakaan.
            Setiap pengguna wajib menjaga kerahasiaan akun masing-masing
            dan bertanggung jawab penuh terhadap aktivitas yang dilakukan menggunakan akun tersebut.
        </p>

        <h5 class="mt-4">3. Pengelolaan Data</h5>
        <p>
            Data anggota, buku, peminjaman, dan kunjungan perpustakaan yang tercatat dalam sistem hanya digunakan 
            untuk kepentingan internal sekolah. Pengelola perpustakaan berhak menambah, mengubah, atau menghapus 
            data sesuai dengan kebijakan yang berlaku di sekolah.
        </p>

        <h5 class="mt-4">4. Tanggung Jawab Pengguna</h5>
        <ul>
            <li>Pengguna wajib memastikan seluruh data yang diinput ke dalam sistem adalah benar dan valid.</li>
            <li>Pihak sekolah tidak bertanggung jawab atas kesalahan data atau penggunaan sistem yang tidak semestinya.</li>
            <li>Setiap pelanggaran terhadap kebijakan penggunaan dapat menyebabkan penonaktifan akun pengguna.</li>
        </ul>

        <h5 class="mt-4">5. Perubahan Syarat dan Ketentuan</h5>
        <p>
            Pengelola berhak melakukan pembaruan terhadap isi syarat dan ketentuan ini sewaktu-waktu tanpa pemberitahuan terlebih dahulu. 
            Setiap perubahan akan diumumkan melalui sistem SIPUPUS atau media komunikasi resmi sekolah.
        </p>

        <h5 class="mt-4">6. Kontak Developer</h5>
        <p>
            Untuk pertanyaan, pelaporan bug, atau permintaan bantuan teknis, Anda dapat menghubungi pengembang aplikasi melalui:
        </p>
        <ul>
            <li>📧 Email: <a href="mailto:ahmadyusupependimarsalih@gmail.com">ahmadyusupependimarsalih@gmail.com</a></li>
            <li>📱 WhatsApp: <a href="https://wa.me/62895331815134" target="_blank">0895-3318-15134</a></li>
        </ul>
        <p>
            Developer: <strong>Ahmad Yusup Ependi Marsalih</strong><br>
            Status: <em>Mahasiswa Magang di SMP Negeri 2 Tarumajaya</em>
        </p>

        <h5 class="mt-4">7. Ketentuan Lisensi dan Kepemilikan</h5>
        <p>
            Aplikasi <strong>SIPUPUS</strong> merupakan karya pengembang (developer) yang diberikan secara cuma-cuma kepada 
            <strong>SMP Negeri 2 Tarumajaya</strong> untuk tujuan pendidikan dan operasional internal sekolah. 
            Dilarang keras memperjualbelikan, mendistribusikan, atau memodifikasi aplikasi ini untuk kepentingan komersial tanpa izin tertulis 
            dari pengembang. Setiap bentuk pelanggaran terhadap ketentuan ini dapat dikenakan tindakan hukum sesuai ketentuan yang berlaku.
        </p>

        <p class="text-muted mt-4 mb-0">
            © {{ date('Y') }} SIPUPUS — Dikembangkan oleh Ahmad Yusup Ependi Marsalih.
        </p>
    </div>
</div>
@endsection
