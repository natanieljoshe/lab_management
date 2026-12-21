<?php

namespace App\Providers;

use App\Enums\IssueStatus;
use App\Enums\RepairStatus;
use App\Enums\SuggestionStatus;
use App\Models\LabIssue;
use App\Models\Period;
use App\Models\Repairs_item;
use App\Models\Suggestion;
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

            try {
                $view->with('helpdeskBadges', [
                    'pending_repairs' => Schema::hasTable('repairs_items')
                        ? Repairs_item::where('status', RepairStatus::PENDING->value)->count()
                        : 0,
                    'open_issues' => Schema::hasTable('lab_issues')
                        ? LabIssue::where('status', IssueStatus::OPEN->value)->count()
                        : 0,
                    'submitted_suggestions' => Schema::hasTable('suggestions')
                        ? Suggestion::where('status', SuggestionStatus::SUBMITTED->value)->count()
                        : 0,
                ]);
            } catch (\Throwable $e) {
                $view->with('helpdeskBadges', [
                    'pending_repairs' => 0,
                    'open_issues' => 0,
                    'submitted_suggestions' => 0,
                ]);
            }
        });
    }
}
