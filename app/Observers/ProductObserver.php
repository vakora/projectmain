<?php

namespace App\Observers;

use App\Models\Product;
use Carbon\Carbon;

class ProductObserver
{
    /**
     * Handle the Product "saving" event.
     * Reset sale_price if date range has expired
     */
    public function saving(Product $product): void
    {
        if ($product->sale_price && $product->date_on_sale_to) {
            if (Carbon::now()->gt($product->date_on_sale_to)) {
                // Sale period has ended
                $product->sale_price = null;
                $product->date_on_sale_from = null;
                $product->date_on_sale_to = null;
            }
        }
    }

    /**
     * Handle the Product "retrieved" event.
     * Check if sale is still valid when loading from database
     */
    public function retrieved(Product $product): void
    {
        if ($product->sale_price && $product->date_on_sale_to) {
            if (Carbon::now()->gt($product->date_on_sale_to)) {
                // Don't save, just modify the loaded instance
                $product->setAttribute('sale_price', null);
            }
        }
    }
}
