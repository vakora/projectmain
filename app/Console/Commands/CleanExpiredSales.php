<?php

namespace App\Console\Commands;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanExpiredSales extends Command
{
    protected $signature = 'products:clean-expired-sales';
    protected $description = 'Remove expired sale prices from products';

    public function handle()
    {
        $now = Carbon::now();

        $count = Product::whereNotNull('sale_price')
            ->whereNotNull('date_on_sale_to')
            ->where('date_on_sale_to', '<', $now)
            ->update([
                'sale_price' => null,
                'date_on_sale_from' => null,
                'date_on_sale_to' => null,
            ]);

        $this->info("✅ Cleaned {$count} expired sale prices.");

        return Command::SUCCESS;
    }
}
