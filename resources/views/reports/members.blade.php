@extends('layoutes.main')

@section('styles')
{{-- CSS Khusus untuk Halaman Cetak --}}
<style>
    @media print {
        /* Sembunyikan elemen yang tidak perlu dicetak */
        .no-print, .sb-sidenav, .sb-topnav, .breadcrumb, .row, footer, h1 {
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
    <h1 class="mt-4">Laporan Anggota</h1>
    <ol class="breadcrumb mb-4 no-print"> 
        <li class="breadcrumb-item active">Statistik Kunjungan dan Keanggotaan</li>
    </ol>

    {{-- 1. KARTU STATISTIK (KPI) - Total 6 Kartu --}}
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalSiswa }}</div>
                    <p class="mb-0">Total Siswa Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalGuru }}</div>
                    <p class="mb-0">Total Guru Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalStaf }}</div>
                    <p class="mb-0">Total Staf TU Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-secondary text-white mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalActiveMembers }}</div>
                    <p class="mb-0">Total Anggota Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-dark mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalVisitsFiltered }}</div>
                    <p class="mb-0">Kunjungan (Filter: {{ $filterType }})</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalLoansActive }}</div>
                    <p class="mb-0">Total Peminjam Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-dark text-white mb-4">
                <div class="card-body">
                    <div class="fs-4">{{ $totalLoansAll }}</div>
                    <p class="mb-0">Total Pinjaman Anggota</p>
                </div>
            </div>
        </div>
    </div> 

    {{-- Filter dan Tombol Cetak --}}
    <div class="d-flex justify-content-end mb-3 no-print">
        <form action="{{ route('reports.members') }}" method="GET" class="d-flex align-items-center me-2">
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
    <div class="row">
        {{-- GRAFIK 1: TREN KUNJUNGAN (LINE) --}}
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Grafik Tren Kunjungan (Filter: {{ $filterName }})
                </div>
                <div class="card-body chart-canvas-container">
                    @if($chartVisitData->isEmpty())
                        <div class="alert alert-warning text-center">Tidak ada data kunjungan.</div>
                    @else
                        <canvas id="myLineChart" width="100%" height="30"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        {{-- GRAFIK 2: TOP 3 PENGUNJUNG (BAR) --}}
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Top 3 Pengunjung Teraktif
                </div>
                <div class="card-body chart-canvas-container">
                    @if($chartVisitorData->isEmpty())
                        <div class="alert alert-warning text-center">Tidak ada data.</div>
                    @else
                        <canvas id="myBarChartVisitors" width="100%" height="40"></canvas>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- GRAFIK 3: TOP 3 PEMINJAM (BAR) --}}
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Top 3 Peminjam Terbanyak
                </div>
                <div class="card-body chart-canvas-container">
                    @if($chartBorrowerData->isEmpty())
                        <div class="alert alert-warning text-center">Tidak ada data.</div>
                    @else
                        <canvas id="myBarChartBorrowers" width="100%" height="40"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div> 

    {{-- DATA MENTAH (HANYA UNTUK PRINT) - SESUAI MOCK-UP --}}
    <div class="print-only-table" style="display: none;">
        <h3 style="text-align: center; margin-bottom: 20px;">LAPORAN ANGGOTA SIPUPUS</h3>
        
        <table class="table table-bordered table-sm" style="width: 100%;">
            <tbody>
                <tr>
                    <td style="width: 40%;">Total Anggota Aktif</td>
                    <td style="width: 60%;">{{ $totalActiveMembers }}</td>
                </tr>
                <tr>
                    <td>- Total Siswa</td>
                    <td>{{ $totalSiswa }}</td>
                </tr>
                <tr>
                    <td>- Total Guru</td>
                    <td>{{ $totalGuru }}</td>
                </tr>
                <tr>
                    <td>- Total Staf TU</td>
                    <td>{{ $totalStaf }}</td>
                </tr>
                <tr>
                    <td>Total Peminjam Aktif</td>
                    <td>{{ $totalLoansActive }}</td>
                </tr>
                <tr>
                    <td>Total Pinjaman Anggota</td>
                    <td>{{ $totalLoansAll }}</td>
                </tr>
                <tr style="background-color: #f0f0f0;">
                    <td colspan="2"><strong>Laporan Aktivitas (Filter: {{ $filterName }})</strong></td>
                </tr>
                <tr>
                    <td>Total Kunjungan (Filter)</td>
                    <td>{{ $totalVisitsFiltered }}</td>
                </tr>
                <tr>
                    <td>Top 3 Pengunjung Teraktif</td>
                    <td>
                        <ol style="margin: 0; padding-left: 20px;">
                        @forelse($topVisitors as $item)
                            <li>{{ $item->nama }} ({{ $item->count }}x)</li>
                        @empty
                            <li>- Tidak ada data -</li>
                        @endforelse
                        </ol>
                    </td>
                </tr>
                <tr>
                    <td>Top 3 Peminjam Terbanyak</td>
                    <td>
                        <ol style="margin: 0; padding-left: 20px;">
                        @forelse($topBorrowers as $item)
                            <li>{{ $item->nama }} ({{ $item->count }}x)</li>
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

    // 2. Logika Grafik Garis (Line Chart) - TREN KUNJUNGAN
    var ctxLine = document.getElementById("myLineChart");
    if (ctxLine) {
        var chartVisitLabels = {!! json_encode($chartVisitLabels) !!};
        var chartVisitData = {!! json_encode($chartVisitData) !!};

        new Chart(ctxLine, {
          type: 'line',
          data: {
            labels: chartVisitLabels,
            datasets: [{
              label: "Jumlah Kunjungan",
              backgroundColor: "rgba(0, 123, 255, 0.2)",
              borderColor: "rgba(0, 123, 255, 1)",
              data: chartVisitData,
              fill: true,
              tension: 0.1
            }],
          },
          options: {
            scales: {
              xAxes: [{ gridLines: { display: false } }],
              yAxes: [{
                ticks: { min: 0, callback: function(value) {if (value % 1 === 0) {return value;}} },
                gridLines: { display: true }
              }],
            },
            legend: { display: false }
          }
        });
    }
    
    // 3. Logika Grafik Batang (Bar Chart) - TOP 3 PENGUNJUNG
    var ctxVisitors = document.getElementById("myBarChartVisitors");
    if (ctxVisitors) {
        var chartVisitorLabels = {!! json_encode($chartVisitorLabels) !!};
        var chartVisitorData = {!! json_encode($chartVisitorData) !!};

        new Chart(ctxVisitors, {
          type: 'bar', 
          data: {
            labels: chartVisitorLabels,
            datasets: [{
              label: "Jumlah Kunjungan",
              backgroundColor: "rgba(40, 167, 69, 1)", // Hijau
              data: chartVisitorData,
            }],
          },
          options: {
            scales: {
              xAxes: [{ gridLines: { display: false } }],
              yAxes: [{
                ticks: { min: 0, callback: function(value) {if (value % 1 === 0) {return value;}} },
              }],
            },
            legend: { display: false }
          }
        });
    }

    // 4. Logika Grafik Batang (Bar Chart) - TOP 3 PEMINJAM
    var ctxBorrowers = document.getElementById("myBarChartBorrowers");
    if (ctxBorrowers) {
        var chartBorrowerLabels = {!! json_encode($chartBorrowerLabels) !!};
        var chartBorrowerData = {!! json_encode($chartBorrowerData) !!};

        new Chart(ctxBorrowers, {
          type: 'bar', 
          data: {
            labels: chartBorrowerLabels,
            datasets: [{
              label: "Jumlah Peminjaman",
              backgroundColor: "rgba(255, 193, 7, 1)", // Kuning
              data: chartBorrowerData,
            }],
          },
          options: {
            scales: {
              xAxes: [{ gridLines: { display: false } }],
              yAxes: [{
                ticks: { min: 0, callback: function(value) {if (value % 1 === 0) {return value;}} },
              }],
            },
            legend: { display: false }
          }
        });
    }
</script>
@endsection