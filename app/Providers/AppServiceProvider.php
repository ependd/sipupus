<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // 1. IMPORT GATE
use App\Models\User;                   // 2. IMPORT MODEL USER

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    { // KOREKSI: Kurung kurawal harus ada di sini
        
        // 3. TAMBAHKAN LOGIKA HAK AKSES DI SINI
        
        /**
         * Gate 'access-admin-features' hanya akan mengizinkan user
         * yang memiliki role 'admin'.
         */
        Gate::define('access-admin-features', function (User $user) {
            return $user->role === 'admin';
        });
    }
}