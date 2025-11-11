<?php
// database/seeders/WooCommerceProductCategorySeeder.php

namespace Database\Seeders;

use App\Services\WooCommerceImportService;
use App\Services\WooCommerceService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Exception;

class WooCommerceProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Importing Product Categories from WooCommerce...');
        $this->command->newLine();

        try {
            $wooCommerce = app(WooCommerceService::class);
            $importService = app(WooCommerceImportService::class);

            // Test connection
            $this->command->info('Testing API connection...');
            if (!$wooCommerce->testConnection()) {
                $this->command->error('❌ Cannot connect to WooCommerce API');
                return;
            }
            $this->command->info('✅ Connected successfully!');
            $this->command->newLine();

            // Import
            $batchSize = config('woocommerce.import.batch_size', 10);
            $this->command->info("Batch size: {$batchSize}");
            $this->command->newLine();

            $stats = $importService->importCategories($batchSize);

            // Display results
            $this->command->newLine();
            $this->command->table(
                ['Metric', 'Count'],
                [
                    ['Total', $stats['total']],
                    ['Created', $stats['created']],
                    ['Updated', $stats['updated']],
                    ['Failed', $stats['failed']],
                ]
            );

            $this->command->info('✅ Import completed!');

        } catch (Exception $e) {
            $this->command->error('❌ Import failed: ' . $e->getMessage());
            Log::error('Seeder import failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
