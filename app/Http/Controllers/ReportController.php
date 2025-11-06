<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Student; // <-- 1. IMPORT MODEL STUDENT
use App\Models\Guest;   // <-- 2. IMPORT MODEL GUEST
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Menampilkan dashboard Laporan Buku.
     */
    public function bookReport(Request $request)
    {
        // ===================================
        // 1. DATA KARTU STATISTIK (KPI)
        // ===================================
        $totalBooks = Book::count(); 
        $totalCategories = Category::count();
        $totalAuthors = Author::count();
        $totalAssetValue = Book::sum(DB::raw('price * stock')); 
        $totalFines = Loan::whereIn('status', ['Dikembalikan', 'Terlambat'])
                          ->sum('fine_incurred');

        // ===================================
        // 2. DATA FILTER WAKTU
        // ===================================
        $filterType = $request->input('filter', 'monthly'); 
        $dateLimit = Carbon::today();
        $filterName = "30 Hari Terakhir"; // Teks untuk tampilan cetak

        if ($filterType === 'weekly') {
            $dateLimit = $dateLimit->subWeek();
            $filterName = "7 Hari Terakhir";
        } elseif ($filterType === 'yearly') {
            $dateLimit = $dateLimit->subYear();
            $filterName = "1 Tahun Terakhir";
        } else {
            $filterType = 'monthly';
            $dateLimit = $dateLimit->subMonth();
        }

        // ===================================
        // 3. KPI DINAMIS: Denda (Berdasarkan Filter)
        // ===================================
        $dynamicFines = Loan::whereIn('status', ['Dikembalikan', 'Terlambat'])
                            ->where('date_returned', '>=', $dateLimit) 
                            ->sum('fine_incurred');

        // ===================================
        // 4. DATA CHART 1: KATEGORI (TOP 3)
        // ===================================
        $mostBorrowedCategories = Loan::join('books', 'loans.book_id', '=', 'books.id')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->where('loans.date_borrowed', '>=', $dateLimit)
            ->select(
                'categories.name as category_name', 
                DB::raw('COUNT(loans.id) as borrow_count')
            )
            ->groupBy('categories.name')
            ->orderBy('borrow_count', 'DESC')
            ->limit(3) // KOREKSI: Diubah dari 10 menjadi 3
            ->get();
            
        $chartCategoryLabels = $mostBorrowedCategories->pluck('category_name');
        $chartCategoryData = $mostBorrowedCategories->pluck('borrow_count');

        // ===================================
        // 5. DATA CHART 2: TOP 5 BUKU
        // ===================================
        $mostBorrowedBooks = Loan::join('books', 'loans.book_id', '=', 'books.id')
            ->where('loans.date_borrowed', '>=', $dateLimit)
            ->select(
                'books.title as book_title', 
                DB::raw('COUNT(loans.id) as borrow_count')
            )
            ->groupBy('books.title')
            ->orderBy('borrow_count', 'DESC')
            ->limit(5)
            ->get();
            
        $chartBookLabels = $mostBorrowedBooks->pluck('book_title');
        $chartBookData = $mostBorrowedBooks->pluck('borrow_count');
        
        // Data untuk Halaman Cetak
        $printDate = Carbon::now()->isoFormat('D MMMM YYYY'); // Misal: 5 November 2025

        // Kirim semua data ke view
        return view('reports.books', compact(
            'totalBooks',
            'totalCategories',
            'totalAuthors',
            'totalAssetValue',
            'totalFines',
            'dynamicFines',
            'chartCategoryLabels',
            'chartCategoryData',
            'mostBorrowedCategories', // Data mentah untuk tabel cetak
            'chartBookLabels',
            'chartBookData',
            'mostBorrowedBooks', // Data mentah untuk tabel cetak
            'filterType',
            'filterName', // Nama filter untuk cetak
            'printDate' // Tanggal cetak
        ));
    }

    /**
     * KODE BARU: Menampilkan dashboard Laporan Anggota.
     */
    public function memberReport(Request $request)
    {
        // --- 1. DATA KARTU STATISTIK (KPI) ---
        $totalActiveMembers = Student::where('status', 'Aktif')->count();

        $totalSiswa = Student::where('status', 'Aktif')
            ->whereNotIn('kelas', ['Guru', 'Staf TU'])
            ->count();

        $totalGuru = Student::where('status', 'Aktif')
            ->where('kelas', 'LIKE', 'Guru%')
            ->count();

        $totalStaf = Student::where('status', 'Aktif')
            ->where('kelas', 'LIKE', 'Staf TU%')
            ->count();

        $totalLoansActive = Loan::where('status', 'Dipinjam')->distinct('student_nis')->count();

        // ✅ Tambahan baru
        $totalLoansAll = Loan::count(); // Total seluruh transaksi peminjaman

        // --- 2. FILTER WAKTU ---
        $filterType = $request->input('filter', 'monthly');
        $dateLimit = Carbon::today();
        $format = 'd/m/Y';
        $printDate = Carbon::now()->isoFormat('D MMMM YYYY');
        $filterName = "30 Hari Terakhir";

        if ($filterType === 'weekly') {
            $dateLimit = $dateLimit->subWeek();
            $filterName = "7 Hari Terakhir";
        } elseif ($filterType === 'yearly') {
            $dateLimit = $dateLimit->subYear();
            $format = 'm/Y';
            $filterName = "1 Tahun Terakhir";
        } else {
            $filterType = 'monthly';
            $dateLimit = $dateLimit->subMonth();
        }

        $totalVisitsFiltered = Guest::where('tanggal', '>=', $dateLimit)->count();

        // --- 3. DATA GRAFIK KUNJUNGAN ---
        $query = Guest::where('tanggal', '>=', $dateLimit)
            ->select(DB::raw('DATE(tanggal) as visit_date'), DB::raw('COUNT(id) as visit_count'))
            ->groupBy('visit_date')
            ->orderBy('visit_date', 'ASC');

        if ($filterType === 'yearly') {
            $query = Guest::where('tanggal', '>=', $dateLimit)
                ->select(DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as visit_date"), DB::raw('COUNT(id) as visit_count'))
                ->groupBy('visit_date')
                ->orderBy('visit_date', 'ASC');
        }

        $visitsData = $query->get();
        $chartVisitLabels = $visitsData->pluck('visit_date')->map(function ($date) use ($format) {
            return Carbon::parse($date)->format($format);
        });
        $chartVisitData = $visitsData->pluck('visit_count');

        // --- 4. TOP 3 PENGUNJUNG ---
        $topVisitors = Guest::where('tanggal', '>=', $dateLimit)
            ->select('nama', DB::raw('count(id) as count'))
            ->groupBy('nama')
            ->orderBy('count', 'desc')
            ->limit(3)
            ->get();

        $chartVisitorLabels = $topVisitors->pluck('nama');
        $chartVisitorData = $topVisitors->pluck('count');

        // --- 5. TOP 3 PEMINJAM ---
        $topBorrowers = Loan::join('students', 'loans.student_nis', '=', 'students.nis')
            ->where('loans.date_borrowed', '>=', $dateLimit)
            ->select('students.nama', DB::raw('count(loans.id) as count'))
            ->groupBy('students.nama')
            ->orderBy('count', 'desc')
            ->limit(3)
            ->get();

        $chartBorrowerLabels = $topBorrowers->pluck('nama');
        $chartBorrowerData = $topBorrowers->pluck('count');

        // --- 6. KIRIM KE VIEW ---
        return view('reports.members', compact(
            'totalActiveMembers', 'totalSiswa', 'totalGuru', 'totalStaf',
            'totalVisitsFiltered', 'totalLoansActive', 'totalLoansAll',
            'chartVisitLabels', 'chartVisitData',
            'chartVisitorLabels', 'chartVisitorData', 'topVisitors',
            'chartBorrowerLabels', 'chartBorrowerData', 'topBorrowers',
            'filterType', 'filterName', 'printDate'
        ));
    }
}