<?php

namespace App\Providers;

use App\Livewire\CustomMediaPicker;
use App\Livewire\MediaPickerModal;
use App\Models\Product;
use App\Observers\ProductObserver;
use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Payment Gateway Factory
        $this->app->singleton('payment.factory', function ($app) {
            return new PaymentGatewayFactory();
        });

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Livewire::component('media-picker-modal', MediaPickerModal::class);
        Product::observe(ProductObserver::class);
    }
}
