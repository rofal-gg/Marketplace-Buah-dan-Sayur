<?php

namespace App\Providers;

use App\Models\KeranjangItem;
use App\Services\OrderPricingService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Blade::directive('rupiah', function ($nominal): string {
            return OrderPricingService::class . '::rupiah(' . $nominal . ')';
        });

        View::composer('layouts.app', function ($view): void {
            $jumlahKeranjang = 0;

            if (Auth::check() && Auth::user()?->isPelanggan()) {
                try {
                    $jumlahKeranjang = KeranjangItem::where('pengguna_id', Auth::id())->count();
                } catch (Throwable) {
                    $jumlahKeranjang = 0;
                }
            }

            $view->with('jumlahKeranjangNav', $jumlahKeranjang);
        });
    }
}
