<?php

namespace App\Providers;

use App\Models\CompanyInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use View;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        $companydata = CompanyInfo::first();

        View::share('company_info_share', $companydata);

        Paginator::useBootstrapFive();

        if (!file_exists(public_path('build/manifest.json')) && file_exists(public_path('build/.vite/manifest.json'))) {
            app(\Illuminate\Foundation\Vite::class)->useManifestFilename('.vite/manifest.json');
        }
    }
}
