@extends('layoutes.main')

@section('styles')
{{-- CSS Khusus untuk Halaman Cetak --}}
<style>
    @media print {
        /* Sembunyikan elemen yang tidak perlu dicetak */
        /* KOREKSI: Tambahkan 'footer' ke daftar ini */
        .no-print, .sb-sidenav, .sb-topnav, .breadcrumb, .row, footer {
            display: none !important;
        }
        
        /* Tampilkan area laporan dan pastikan lebarnya penuh */
        #layoutSidenav_content {
            margin-left: 0 !important;
            padding: 0 !important;
            top: 0 !important;
        }
        
        #report-area {
            width: 100%;
        }
        
        /* Tampilkan HANYA tabel laporan cetak */
        .print-only-table {
            display: block !important; 
            visibility: visible !important;
            width: 90%;
            margin: 0 auto; 
        }
        
        /* Style untuk tabel cetak */
        .print-only-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .print-only-table th, .print-only-table td {
            border: 1px solid #000;
            padding: 8px;
            visibility: visible !important;
        }
        .print-only-table h3 {
            text-align: center;
            visibility: visible !important;
        }
        .print-only-table .print-date {
            text-align: right;
            margin-top: 20px;
            visibility: visible !important;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4" id="report-area"> 
    
    {{-- BAGIAN TAMPILAN INTERAKTIF (NON-PRINT) --}}
    <div class="no-print">
        <h1 class="mt-4">Laporan Buku</h1>
        <ol class="breadcrumb mb-4 no-print"> 
            <li class="breadcrumb-item active">Statistik dan Laporan Katalog Buku</li>
        </ol>

        {{-- 1. KARTU STATISTIK (KPI) --}}
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4">{{ $totalBooks }}</div>
                                <p class="mb-0">Total Judul Buku</p>
                            </div>
                            <i class="fas fa-book fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4">{{ $totalCategories }}</div>
                                <p class="mb-0">Total Kategori</p>
                            </div>
                            <i class="fas fa-tags fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-dark mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4">{{ $totalAuthors }}</div>
                                <p class="mb-0">Total Penulis</p>
                            </div>
                            <i class="fas fa-user-pen fa-2x text-dark-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</div>
                                <p class="mb-0">Total Aset Buku</p>
                            </div>
                            <i class="fas fa-rupiah-sign fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4">Rp {{ number_format($totalFines, 0, ',', '.') }}</div>
                                <p class="mb-0">Total Denda (Semua)</p>
                            </div>
                            <i class="fas fa-money-bill-wave fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4" style="background-color: #c82333 !important; border-color: #c82333 !important;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fs-4">Rp {{ number_format($dynamicFines, 0, ',', '.') }}</div>
                                <p class="mb-0">Denda (Filter: {{ $filterType }})</p>
                            </div>
                            <i class="fas fa-filter-circle-dollar fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div> 

        {{-- Filter dan Tombol Cetak --}}
        <div class="d-flex justify-content-end mb-3 no-print">
            <form action="{{ route('reports.books') }}" method="GET" class="d-flex align-items-center me-2">
                <label class="form-label me-2 mb-0">Filter:</label>
                <select name="filter" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="weekly" {{ $filterType == 'weekly' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="monthly" {{ $filterType == 'monthly' ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="yearly" {{ $filterType == 'yearly' ? 'selected' : '' }}>1 Tahun Terakhir</option>
                </select>
            </form>
            <button class="btn btn-sm btn-primary" id="print-report-btn">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </div>

        {{-- GRAFIK (CHART) --}}
        <div class="row" id="chart-container-row">
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-1"></i>
                        Top 5 Buku Paling Sering Dipinjam
                    </div>
                    <div class="card-body chart-canvas-container">
                        @if($chartBookData->isEmpty())
                            <div class="alert alert-warning text-center">Tidak ada data.</div>
                        @else
                            <canvas id="myBarChartBooks" width="100%" height="40"></canvas>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-1"></i>
                        Top 3 Kategori Paling Sering Dipinjam
                    </div>
                    <div class="card-body chart-canvas-container">
                        @if($chartCategoryData->isEmpty())
                            <div class="alert alert-warning text-center">Tidak ada data.</div>
                        @else
                            <canvas id="myBarChartCategories" width="100%" height="40"></canvas>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div> 


    {{-- =============================================== --}}
    {{-- BAGIAN KHUSUS CETAK (MIRIP WORD) --}}
    {{-- =============================================== --}}
    <div class="print-only-table" style="display: none;">
        <h3 style="text-align: center; margin-bottom: 20px;">LAPORAN BUKU SIPUPUS</h3>
        
        <table class="table table-bordered table-sm" style="width: 100%;">
            <tbody>
                <tr>
                    <td style="width: 40%;">Total Judul Buku</td>
                    <td style="width: 60%;">{{ $totalBooks }}</td>
                </tr>
                <tr>
                    <td>Total Kategori</td>
                    <td>{{ $totalCategories }}</td>
                </tr>
                <tr>
                    <td>Total Penulis</td>
                    <td>{{ $totalAuthors }}</td>
                </tr>
                <tr>
                    <td>Total Aset Buku</td>
                    <td>Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Denda (Semua)</td>
                    <td>Rp {{ number_format($totalFines, 0, ',', '.') }}</td>
                </tr>
                
                {{-- Data Dinamis Sesuai Filter --}}
                <tr style="background-color: #f0f0f0;">
                    <td colspan="2"><strong>Laporan Peminjaman (Filter: {{ $filterName }})</strong></td>
                </tr>
                <tr>
                    <td>Denda (Filter)</td>
                    <td>Rp {{ number_format($dynamicFines, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>TOP 5 Buku Sering Dipinjam</td>
                    <td>
                        <ol style="margin: 0; padding-left: 20px;">
                        @forelse($mostBorrowedBooks as $book)
                            <li>{{ $book->book_title }} ({{ $book->borrow_count }}x)</li>
                        @empty
                            <li>- Tidak ada data -</li>
                        @endforelse
                        </ol>
                    </td>
                </tr>
                <tr>
                    <td>Top 3 Kategori Sering Dipinjam</td>
                    <td>
                        <ol style="margin: 0; padding-left: 20px;">
                        @forelse($mostBorrowedCategories as $category)
                            <li>{{ $category->category_name }} ({{ $category->borrow_count }}x)</li>
                        @empty
                            <li>- Tidak ada data -</li>
                        @endforelse
                        </ol>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <div class="print-date" style="text-align: right; margin-top: 20px;">
            Dicetak pada: {{ $printDate }}
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // 1. Logika Tombol Cetak
    document.getElementById('print-report-btn').addEventListener('click', function() {
        window.print();
    });

    // 2. Logika Grafik Batang (Bar Chart) - KATEGORI (TOP 3)
    var ctxCategories = document.getElementById("myBarChartCategories");
    if (ctxCategories) {
        var chartCategoryLabels = {!! json_encode($chartCategoryLabels) !!};
        var chartCategoryData = {!! json_encode($chartCategoryData) !!};

        new Chart(ctxCategories, {
          type: 'bar', 
          data: {
            labels: chartCategoryLabels,
            datasets: [{
              label: "Jumlah Peminjaman",
              backgroundColor: "rgba(0, 123, 255, 1)", 
              borderColor: "rgba(0, 123, 255, 1)",
              data: chartCategoryData,
            }],
          },
          options: {
            scales: {
              xAxes: [{ gridLines: { display: false }, ticks: { maxTicksLimit: 10 } }],
              yAxes: [{
                ticks: { min: 0, maxTicksLimit: 5, callback: function(value) {if (value % 1 === 0) {return value;}} },
                gridLines: { display: true }
              }],
            },
            legend: { display: false }
          }
        });
    }
    
    // 3. Logika Grafik Batang (Bar Chart) - TOP 5 BUKU
    var ctxBooks = document.getElementById("myBarChartBooks");
    if (ctxBooks) {
        var chartBookLabels = {!! json_encode($chartBookLabels) !!};
        var chartBookData = {!! json_encode($chartBookData) !!};

        new Chart(ctxBooks, {
          type: 'bar', 
          data: {
            labels: chartBookLabels,
            datasets: [{
              label: "Jumlah Peminjaman",
              backgroundColor: "rgba(40, 167, 69, 1)", // Warna Hijau
              borderColor: "rgba(40, 167, 69, 1)",
              data: chartBookData,
            }],
          },
          options: {
            scales: {
              xAxes: [{ gridLines: { display: false }, ticks: { maxTicksLimit: 5 } }],
              yAxes: [{
                ticks: { min: 0, maxTicksLimit: 5, callback: function(value) {if (value % 1 === 0) {return value;}} },
                gridLines: { display: true }
              }],
            },
            legend: { display: false }
          }
        });
    }
</script>
@endsection