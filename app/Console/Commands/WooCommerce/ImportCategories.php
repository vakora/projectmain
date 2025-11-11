<?php
// app/Console/Commands/WooCommerce/ImportCategories.php

namespace App\Console\Commands\WooCommerce;

use App\Services\WooCommerceImportService;
use App\Services\WooCommerceService;
use Illuminate\Console\Command;
use Exception;

class ImportCategories extends Command
{
    protected $signature = 'woocommerce:import-categories
                            {--batch-size=10 : Number of categories to fetch per request}
                            {--test : Test connection without importing}';

    protected $description = 'Import product categories from WooCommerce to Laravel';

    protected $progressBar;
    protected $lastMessage = '';

    public function handle(WooCommerceService $wooCommerce, WooCommerceImportService $importService): int
    {
        $this->info('🚀 WooCommerce Category Import');
        $this->newLine();

        // Test connection first
        if ($this->option('test')) {
            return $this->testConnection($wooCommerce);
        }

        // Confirm before proceeding
        if (!$this->confirm('This will import/update product categories from WooCommerce. Continue?', true)) {
            $this->warn('Import cancelled.');
            return Command::FAILURE;
        }

        try {
            $batchSize = (int) $this->option('batch-size');

            $this->info('Testing WooCommerce API connection...');
            if (!$wooCommerce->testConnection()) {
                $this->error('❌ Cannot connect to WooCommerce API. Check your credentials.');
                return Command::FAILURE;
            }
            $this->info('✅ Connection successful!');
            $this->newLine();

            // Start import with progress callback
            $this->info('Starting category import...');
            $this->info("Batch size: {$batchSize} categories per request");
            $this->newLine();

            // Set up progress callback
            $importService->setProgressCallback(function ($message, $data) {
                $this->updateProgress($message, $data);
            });

            $stats = $importService->importCategories($batchSize);

            $this->newLine(2);

            // Display results
            $this->displayResults($stats);

            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->newLine();
            $this->error('❌ Import failed: ' . $e->getMessage());

            if ($this->getOutput()->isVerbose()) {
                $this->error($e->getTraceAsString());
            }

            return Command::FAILURE;
        }
    }

    /**
     * Update progress display
     */
    protected function updateProgress(string $message, array $data): void
    {
        // Only show different messages to avoid spam
        if ($this->lastMessage === $message) {
            return;
        }

        $this->lastMessage = $message;

        $created = $data['created'] ?? 0;
        $updated = $data['updated'] ?? 0;
        $failed = $data['failed'] ?? 0;
        $skipped = $data['skipped'] ?? 0;
        $processed = $data['processed'] ?? 0;
        $total = $data['total'] ?? 0;

        // Show progress with emoji indicators
        $status = sprintf(
            '[✓ %d | ↻ %d | ✗ %d | ⏭ %d]',
            $created,
            $updated,
            $failed,
            $skipped
        );

        $progressText = $total > 0 ? sprintf(' (%d/%d)', $processed, $total) : '';

        $this->line(sprintf(
            '%s %s %s',
            $status,
            $message,
            $progressText
        ));
    }

    /**
     * Test connection
     */
    protected function testConnection(WooCommerceService $wooCommerce): int
    {
        $this->info('Testing WooCommerce API connection...');

        try {
            if ($wooCommerce->testConnection()) {
                $this->info('✅ Connection successful!');
                $this->newLine();

                // Fetch first page to show sample
                $response = $wooCommerce->getProductCategories(1, 5);

                if ($response['success'] && !empty($response['data'])) {
                    $this->info('Sample categories:');
                    $this->table(
                        ['ID', 'Name', 'Slug', 'Parent'],
                        collect($response['data'])->map(fn($cat) => [
                            $cat['id'],
                            $cat['name'],
                            $cat['slug'],
                            $cat['parent'] ?: '-',
                        ])->toArray()
                    );

                    $totalCount = $wooCommerce->getTotalCategoriesCount();
                    $this->newLine();
                    $this->info("📊 Total categories in WooCommerce: {$totalCount}");
                }

                return Command::SUCCESS;
            }

            $this->error('❌ Connection failed');
            return Command::FAILURE;

        } catch (Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Display final results
     */
    protected function displayResults(array $stats): void
    {
        $this->info('📊 Import Summary:');
        $this->newLine();

        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Categories', $stats['total']],
                ['✅ Created', $stats['created']],
                ['🔄 Updated', $stats['updated']],
                ['❌ Failed', $stats['failed']],
                ['⏭️  Skipped', $stats['skipped']],
            ]
        );

        $this->newLine();

        if ($stats['failed'] > 0) {
            $this->warn("⚠️  {$stats['failed']} categories failed to import. Check logs for details.");
            $this->line('Run: tail -f storage/logs/laravel.log');
        } else {
            $this->info('✅ All categories imported successfully!');
        }
    }
}
