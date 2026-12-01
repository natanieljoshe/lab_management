<?php

namespace App\Providers;

use App\Models\Period;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer(['layouts.admin'], function ($view) {
            try {
                if (Schema::hasTable('periods')) {
                    $globalPeriods = Period::orderBy('academic_year', 'desc')
                        ->orderBy('semester', 'desc')
                        ->get();
                    $globalActivePeriod = $globalPeriods->firstWhere('active', true) ?? $globalPeriods->first();
                    $view->with([
                        'globalPeriods' => $globalPeriods,
                        'globalActivePeriod' => $globalActivePeriod,
                    ]);
                }
            } catch (\Throwable $e) {
                $view->with([
                    'globalPeriods' => collect(),
                    'globalActivePeriod' => null,
                ]);
            }
        });
    }
}
