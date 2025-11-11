<?php
// database/seeders/ProductFeaturesSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ProductFeaturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting WooCommerce Product Features Import...');
        $this->command->newLine();

        try {
            // Run the import command
            $exitCode = Artisan::call('woocommerce:import-features', [
                '--batch-size' => 20,
            ]);

            if ($exitCode === 0) {
                $this->command->info('✅ Product features imported successfully!');
            } else {
                $this->command->error('❌ Product features import failed!');
            }

            // Display command output
            $this->command->line(Artisan::output());

        } catch (\Exception $e) {
            $this->command->error('❌ Error during import: ' . $e->getMessage());
            Log::error('Product features seeder failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
