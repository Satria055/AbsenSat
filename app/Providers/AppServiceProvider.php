<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\SchoolProfile;
use Illuminate\Support\Facades\Schema;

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
    {
        // Cek apakah tabel sudah ada (mencegah error saat migrate fresh)
        if (Schema::hasTable('school_profiles')) {
            // Ambil data sekolah pertama
            $school = SchoolProfile::first();
            
            // Bagikan variabel $school ke SEMUA view
            View::share('school', $school);
        }
    }
}
