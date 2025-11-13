<?php
// app/Console/Commands/WooCommerce/ImportProductFeatures.php

namespace App\Console\Commands\WooCommerce;

use App\Services\WooCommerceImportService;
use App\Services\WooCommerceService;
use Illuminate\Console\Command;
use Exception;

class ImportProductFeatures extends Command
{
    protected $signature = 'woocommerce:import-features
                            {--batch-size=20 : Number of attributes to fetch per request}
                            {--test : Test connection without importing}';

    protected $description = 'Import product features (attributes) from WooCommerce to Laravel';

    protected $lastMessage = '';

    public function handle(WooCommerceService $wooCommerce, WooCommerceImportService $importService): int
    {
        $this->info('🚀 WooCommerce Product Features Import');
        $this->newLine();

        // Test connection first
        if ($this->option('test')) {
            return $this->testConnection($wooCommerce);
        }

        // Confirm before proceeding
        if (!$this->confirm('این عملیات ویژگی‌های محصول را از WooCommerce وارد/به‌روز می‌کند. ادامه می‌دهید؟', true)) {
            $this->warn('وارد‌سازی لغو شد.');
            return Command::FAILURE;
        }

        try {

            $batchSize = (int) $this->option('batch-size');

            $this->info('تست اتصال به WooCommerce API...');
            if (!$wooCommerce->testConnection()) {
                $this->error('❌ اتصال به WooCommerce API برقرار نشد. اطلاعات احراز هویت را بررسی کنید.');
                return Command::FAILURE;
            }

            $this->info('✅ اتصال موفقیت‌آمیز!');
            $this->newLine();

            // Start import with progress callback
            $this->info('شروع وارد‌سازی ویژگی‌های محصول...');
            $this->info("اندازه دسته: {$batchSize} ویژگی در هر درخواست");
            $this->newLine();

            // Set up progress callback
            $importService->setProgressCallback(function ($message, $data) {
                $this->updateProgress($message, $data);
            });

            $stats = $importService->importProductFeatures($batchSize);

            $this->newLine(2);

            // Display results
            $this->displayResults($stats);

            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->newLine();
            $this->error('❌ وارد‌سازی ناموفق: ' . $e->getMessage());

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
        $this->info('تست اتصال به WooCommerce API...');

        try {
            if ($wooCommerce->testConnection()) {
                $this->info('✅ اتصال موفقیت‌آمیز!');
                $this->newLine();

                // Fetch first page to show sample
                $response = $wooCommerce->getProductAttributes(1, 5);

                if ($response['success'] && !empty($response['data'])) {
                    $this->info('نمونه ویژگی‌ها:');
                    $this->table(
                        ['شناسه', 'نام', 'نامک', 'نوع'],
                        collect($response['data'])->map(fn($attr) => [
                            $attr['id'],
                            $attr['name'],
                            $attr['slug'],
                            $attr['type'],
                        ])->toArray()
                    );

                    $totalCount = $wooCommerce->getTotalAttributesCount();
                    $this->newLine();
                    $this->info("📊 تعداد کل ویژگی‌ها در WooCommerce: {$totalCount}");

                    // Show sample terms for first attribute
                    if (!empty($response['data'][0])) {
                        $firstAttr = $response['data'][0];
                        $terms = $wooCommerce->getAllAttributeTerms($firstAttr['id']);

                        if (!empty($terms)) {
                            $this->newLine();
                            $this->info("نمونه گزینه‌های ویژگی '{$firstAttr['name']}':");
                            $this->table(
                                ['شناسه', 'نام', 'نامک'],
                                collect($terms)->take(5)->map(fn($term) => [
                                    $term['id'],
                                    $term['name'],
                                    $term['slug'],
                                ])->toArray()
                            );
                        }
                    }
                }

                return Command::SUCCESS;
            }

            $this->error('❌ اتصال ناموفق');
            return Command::FAILURE;

        } catch (Exception $e) {
            $this->error('❌ خطا: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Display final results
     */
    protected function displayResults(array $stats): void
    {
        $this->info('📊 خلاصه وارد‌سازی:');
        $this->newLine();

        $this->table(
            ['معیار', 'تعداد'],
            [
                ['کل ویژگی‌ها', $stats['total']],
                ['✅ ایجاد شده', $stats['created']],
                ['🔄 به‌روز شده', $stats['updated']],
                ['❌ ناموفق', $stats['failed']],
                ['⏭️  رد شده', $stats['skipped']],
            ]
        );

        $this->newLine();

        if ($stats['failed'] > 0) {
            $this->warn("⚠️  {$stats['failed']} ویژگی وارد نشد. لاگ‌ها را بررسی کنید.");
            $this->line('دستور: tail -f storage/logs/laravel.log');
        } else {
            $this->info('✅ تمام ویژگی‌ها با موفقیت وارد شدند!');
        }
    }
}
