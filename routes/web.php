<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\LoanController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| SISTEM INFORMASI PENGELOLAAN UNIT PERPUSTAKAAN SEKOLAH (SIPUPUS)
|--------------------------------------------------------------------------
*/

// [KUNCI BREEZE]: Import route autentikasi (Login, Register, Logout, dll.)
require __DIR__.'/auth.php';


// Route yang WAJIB LOGIN (Semua fungsionalitas utama)
Route::middleware(['auth'])->group(function () {
    
    // Redirect halaman utama (dashboard) setelah login ke Buku Tamu
    Route::get('/', function () {
        return redirect()->route('guest.index'); 
    });

    Route::get('/dashboard', function () {
        return redirect()->route('guest.index');
    })->name('dashboard');

    
    /*
    |--------------------------------------------------------------------------
    | 0. ROUTE: PROFIL PENGGUNA (SETTINGS)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | 1. ROUTE: DATA MEMBER (STUDENT)
    |--------------------------------------------------------------------------
    */
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{nis}', [StudentController::class, 'show'])->name('detail');
        Route::get('/{nis}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{nis}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{nis}', [StudentController::class, 'destroy'])->name('destroy');
        Route::get('/{nis}/card', [StudentController::class, 'printCard'])->name('print_card');
        Route::get('/cards/print', [StudentController::class, 'printMassCard'])->name('print_mass_card');
        Route::post('mass-destroy', [StudentController::class, 'massDestroy'])->name('mass_destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | 2. ROUTE: BUKU TAMU (GUESTBOOK)
    |--------------------------------------------------------------------------
    */
    Route::prefix('guest')->name('guest.')->group(function () {
        Route::get('/', [GuestController::class, 'index'])->name('index'); 
        Route::get('/create', [GuestController::class, 'create'])->name('create');
        Route::post('/', [GuestController::class, 'store'])->name('store'); 
        Route::delete('/{id}', [GuestController::class, 'destroy'])->name('destroy'); 
        Route::get('/get-member', [GuestController::class, 'getMember'])->name('getMember'); 
    });


    /*
    |--------------------------------------------------------------------------
    | 3. ROUTE: DATA BUKU (BOOKS)
    |--------------------------------------------------------------------------
    */
    Route::prefix('books')->name('books.')->group(function () {
        Route::get('/', [BookController::class, 'index'])->name('index');
        Route::get('/create', [BookController::class, 'create'])->name('create');
        Route::post('/', [BookController::class, 'store'])->name('store');
        Route::post('/import', [BookController::class, 'import'])->name('import');
        Route::get('/{id}', [BookController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [BookController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BookController::class, 'update'])->name('update');
        Route::delete('/{id}', [BookController::class, 'destroy'])->name('destroy');
        Route::post('mass-destroy', [BookController::class, 'massDestroy'])->name('mass_destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | 4. ROUTE: DATA MASTER (PENULIS, PENERBIT, KATEGORI)
    |--------------------------------------------------------------------------
    */
    
    // Penulis (AUTHORS)
    Route::prefix('authors')->name('authors.')->group(function () {
        Route::get('/', [AuthorController::class, 'index'])->name('index');
        Route::get('/create', [AuthorController::class, 'create'])->name('create');
        Route::post('/', [AuthorController::class, 'store'])->name('store');
        Route::get('/{author}/edit', [AuthorController::class, 'edit'])->name('edit');
        Route::put('/{author}', [AuthorController::class, 'update'])->name('update');
        Route::delete('/{author}', [AuthorController::class, 'destroy'])->name('destroy');
        Route::post('/import', [AuthorController::class, 'storeImport'])->name('import.store');
        Route::post('mass-destroy', [AuthorController::class, 'massDestroy'])->name('mass_destroy');
    });

    // Penerbit (PUBLISHERS)
    Route::prefix('publishers')->name('publishers.')->group(function () {
        Route::get('/', [PublisherController::class, 'index'])->name('index');
        Route::get('/create', [PublisherController::class, 'create'])->name('create');
        Route::post('/', [PublisherController::class, 'store'])->name('store');
        Route::get('/{publisher}/edit', [PublisherController::class, 'edit'])->name('edit');
        Route::put('/{publisher}', [PublisherController::class, 'update'])->name('update');
        Route::delete('/{publisher}', [PublisherController::class, 'destroy'])->name('destroy');
        Route::post('/import', [PublisherController::class, 'storeImport'])->name('import.store');
        Route::post('mass-destroy', [PublisherController::class, 'massDestroy'])->name('mass_destroy');
    });

    // Kategori (CATEGORIES)
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
        Route::post('/import', [CategoryController::class, 'storeImport'])->name('import.store');
        Route::post('mass-destroy', [CategoryController::class, 'massDestroy'])->name('mass_destroy');
    });
    
    
    /*
    |--------------------------------------------------------------------------
    | 5. ROUTE: TRANSAKSI (PEMINJAMAN)
    |--------------------------------------------------------------------------
    */
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [LoanController::class, 'index'])->name('index'); 
        Route::get('/create', [LoanController::class, 'create'])->name('create'); 
        Route::post('/', [LoanController::class, 'store'])->name('store'); 
        Route::post('/{loan}/return', [LoanController::class, 'returnBook'])->name('return');
        Route::post('/{loan}/extend', [LoanController::class, 'extendLoan'])->name('extend');
    });


    /*
    |--------------------------------------------------------------------------
    | 6. ROUTE: FITUR ADMIN (HANYA BISA DIAKSES ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['can:access-admin-features'])->group(function () {
        
        // Rute Akses Pengelola (Manual)
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });
        
        // Rute Pengaturan
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');
        
        // Rute Laporan
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/books', [ReportController::class, 'bookReport'])->name('books');
            Route::get('/members', [ReportController::class, 'memberReport'])->name('members');
        });
    });

    Route::view('/terms', 'terms')->name('terms');

});