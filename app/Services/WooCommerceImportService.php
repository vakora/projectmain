<?php
// app/Services/WooCommerceImportService.php

namespace App\Services;

use App\Models\ProductCategory;
use App\Models\ProductFeature;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Exception;
use Closure;

class WooCommerceImportService
{
    protected WooCommerceService $wooCommerceService;
    protected array $slugMapping = [];
    protected array $wooIdToLaravelId = [];
    protected int $created = 0;
    protected int $updated = 0;
    protected int $failed = 0;
    protected int $skipped = 0;
    protected ?Closure $progressCallback = null;
    protected int $totalCategories = 0;
    protected int $processedCategories = 0;

    public function __construct(WooCommerceService $wooCommerceService)
    {
        $this->wooCommerceService = $wooCommerceService;
    }

    /**
     * Set progress callback for real-time updates
     */
    public function setProgressCallback(?Closure $callback): self
    {
        $this->progressCallback = $callback;
        return $this;
    }

    /**
     * Trigger progress callback
     */
    protected function notifyProgress(string $message, array $data = []): void
    {
        if ($this->progressCallback) {
            ($this->progressCallback)($message, array_merge($data, [
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
                'skipped' => $this->skipped,
                'processed' => $this->processedCategories,
                'total' => $this->totalCategories,
            ]));
        }
    }

    /**
     * Import categories level by level (breadth-first)
     */
    public function importCategories(int $perPage = 20): array
    {
        try {
            Log::info('Starting breadth-first WooCommerce category import', [
                'per_page' => $perPage,
            ]);

            $this->notifyProgress('🔍 تهیه نقشه دسته‌بندی‌های موجود...');

            // Build initial slug mapping
            $this->buildSlugMapping();
            $this->buildWooIdMapping();

            $this->notifyProgress('🌐 شمارش کل دسته‌بندی‌های WooCommerce...');

            // Count total categories for progress tracking
            $this->totalCategories = $this->wooCommerceService->getTotalCategoriesCount();

            $this->notifyProgress("📦 تعداد کل دسته‌بندی‌ها: {$this->totalCategories}");

            // Start with parent categories (parent = 0)
            $this->notifyProgress('🚀 شروع وارد‌سازی سطح به سطح...');
            $this->importCategoriesByLevel(0, $perPage);

            $this->notifyProgress('✅ وارد‌سازی با موفقیت کامل شد!');

            Log::info('Category import completed', [
                'total' => $this->created + $this->updated + $this->skipped,
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
                'skipped' => $this->skipped,
            ]);

            return [
                'success' => true,
                'total' => $this->created + $this->updated + $this->skipped,
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
                'skipped' => $this->skipped,
            ];

        } catch (Exception $e) {
            Log::error('Category import failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->notifyProgress('❌ خطا در وارد‌سازی!', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
            ];
        }
    }

    /**
     * Import categories level by level
     */
    protected function importCategoriesByLevel(int $parentWooId, int $perPage, int $level = 0): void
    {
        // Fetch all categories for this parent
        $categories = $this->wooCommerceService->getCategoriesByParent($parentWooId, $perPage);

        if (empty($categories)) {
            Log::debug('No categories found for parent', ['parent_woo_id' => $parentWooId]);
            return;
        }

        $parentName = $parentWooId === 0 ? 'ریشه' : ($this->wooIdToLaravelId[$parentWooId] ?? "وارد‌نشده #{$parentWooId}");
        $this->notifyProgress("📂 سطح {$level}: در حال پردازش " . count($categories) . " دسته‌بندی (والد: {$parentName})");

        Log::info('Processing category level', [
            'parent_woo_id' => $parentWooId,
            'level' => $level,
            'count' => count($categories),
        ]);

        // Sort by menu_order
        usort($categories, fn($a, $b) => ($a['menu_order'] ?? 0) <=> ($b['menu_order'] ?? 0));

        // Import all categories at this level
        $childWooIds = [];
        foreach ($categories as $index => $categoryData) {
            try {
                $categoryName = $categoryData['name'] ?? 'نامشخص';
                $this->notifyProgress("   └─ در حال وارد‌سازی: {$categoryName}");

                $category = $this->importSingleCategory($categoryData);

                if ($category) {
                    // Track this WooCommerce ID for child processing
                    $childWooIds[] = $categoryData['id'];
                }

                $this->processedCategories++;

            } catch (Exception $e) {
                Log::error('Failed to import category', [
                    'woo_id' => $categoryData['id'],
                    'error' => $e->getMessage(),
                ]);
                $this->failed++;
                $this->notifyProgress("   ✗ خطا: {$categoryData['name']}");
            }

            // Small delay between imports
            usleep(100000); // 0.1 second
        }

        // Now process all children of the categories we just created
        foreach ($childWooIds as $wooId) {
            $this->importCategoriesByLevel($wooId, $perPage, $level + 1);
        }
    }

    /**
     * Import a single category
     */
    protected function importSingleCategory(array $categoryData): ?ProductCategory
    {
        $wooId = $categoryData['id'];
        $name = $categoryData['name'];
        $slug = $this->sanitizeSlug($categoryData['slug']);
        $parentWooId = $categoryData['parent'] ?? 0;

        Log::info('Importing category', [
            'woo_id' => $wooId,
            'name' => $name,
            'slug' => $slug,
            'parent_woo_id' => $parentWooId,
        ]);

        // Find parent Laravel ID
        $parentId = null;
        if ($parentWooId > 0) {
            $parentId = $this->wooIdToLaravelId[$parentWooId] ?? null;

            if (!$parentId) {
                Log::warning('Parent category not found, skipping', [
                    'woo_id' => $wooId,
                    'parent_woo_id' => $parentWooId,
                ]);
                $this->skipped++;
                return null;
            }
        }

        // Ensure unique slug
        $uniqueSlug = $this->ensureUniqueSlug($slug);

        // Prepare category data
        $data = [
            'name' => $name,
            'slug' => $uniqueSlug,
            'parent_id' => $parentId,
            'description' => $categoryData['description'] ?? null,
            'is_active' => true,
            'order' => $categoryData['menu_order'] ?? 0,
        ];

        // Create or update category
        $category = ProductCategory::updateOrCreate(
            ['slug' => $uniqueSlug],
            $data
        );

        $wasRecentlyCreated = $category->wasRecentlyCreated;

        // Handle image
        if (isset($categoryData['image']['src'])) {
            $this->notifyProgress("   └─ دانلود تصویر...");
            $this->downloadAndAttachImage($category, $categoryData['image']['src']);
        }

        // Update mappings
        $this->slugMapping[$uniqueSlug] = $category;
        $this->wooIdToLaravelId[$wooId] = $category->id;

        if ($wasRecentlyCreated) {
            $this->created++;
            $this->notifyProgress("   ✓ ایجاد شد: {$name}");
            Log::info('Category created', [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'parent_id' => $category->parent_id,
            ]);
        } else {
            $this->updated++;
            $this->notifyProgress("   ↻ به‌روز شد: {$name}");
            Log::info('Category updated', [
                'id' => $category->id,
                'name' => $category->name,
            ]);
        }

        return $category;
    }

    /**
     * Build slug to model mapping
     */
    protected function buildSlugMapping(): void
    {
        $categories = ProductCategory::all();

        foreach ($categories as $category) {
            $this->slugMapping[$category->slug] = $category;
        }

        Log::info('Built slug mapping', ['count' => count($this->slugMapping)]);
    }

    /**
     * Build WooCommerce ID to Laravel ID mapping
     */
    protected function buildWooIdMapping(): void
    {
        $this->wooIdToLaravelId = [];
        Log::info('Initialized WooCommerce ID mapping');
    }

    /**
     * Sanitize slug
     */
    protected function sanitizeSlug(string $slug): string
    {
        $slug = urldecode($slug);
        return Str::slug($slug);
    }

    /**
     * Ensure slug is unique
     */
    protected function ensureUniqueSlug(string $slug, int $attempt = 0): string
    {
        $testSlug = $attempt > 0 ? "{$slug}-{$attempt}" : $slug;

        if (isset($this->slugMapping[$testSlug])) {
            return $this->ensureUniqueSlug($slug, $attempt + 1);
        }

        if (ProductCategory::where('slug', $testSlug)->exists()) {
            return $this->ensureUniqueSlug($slug, $attempt + 1);
        }

        return $testSlug;
    }

    /**
     * Download and attach image to category
     */
    protected function downloadAndAttachImage(ProductCategory $category, string $imageUrl): void
    {
        try {
            Log::info('Attempting to download image', [
                'category_id' => $category->id,
                'url' => $imageUrl,
            ]);

            $response = Http::timeout(30)
                ->withOptions([
                    'verify' => config('woocommerce.api.verify_ssl', false),
                    'allow_redirects' => true,
                ])
                ->get($imageUrl);

            if (!$response->successful()) {
                Log::warning('Failed to download image', [
                    'category_id' => $category->id,
                    'url' => $imageUrl,
                    'status' => $response->status(),
                ]);
                return;
            }

            $imageContent = $response->body();
            $fileName = basename(parse_url($imageUrl, PHP_URL_PATH));

            $extension = pathinfo($fileName, PATHINFO_EXTENSION);
            if (empty($extension)) {
                $extension = 'jpg';
            }

            $tempPath = sys_get_temp_dir() . '/' . uniqid('category_') . '.' . $extension;
            file_put_contents($tempPath, $imageContent);

            $category->clearMediaCollection(config('woocommerce.import.media_collection', 'product_category_images'));

            $media = $category->addMedia($tempPath)
                ->usingFileName($fileName)
                ->toMediaCollection(config('woocommerce.import.media_collection', 'product_category_images'));

            $category->update([
                'image' => $media->uuid,
            ]);

            @unlink($tempPath);

            Log::info('Category image successfully attached', [
                'category_id' => $category->id,
                'media_id' => $media->id,
                'uuid' => $media->uuid,
                'file_size' => $media->size,
            ]);

        } catch (Exception $e) {
            Log::warning('Failed to process category image', [
                'category_id' => $category->id,
                'url' => $imageUrl,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get import statistics
     */
    public function getStats(): array
    {
        return [
            'created' => $this->created,
            'updated' => $this->updated,
            'failed' => $this->failed,
            'skipped' => $this->skipped,
            'total' => $this->created + $this->updated + $this->skipped,
        ];
    }

     /**
     * Import product features (attributes) from WooCommerce
     */
    public function importProductFeatures(int $perPage = 20): array
    {
        try {
            Log::info('Starting WooCommerce product features import', [
                'per_page' => $perPage,
            ]);

            $this->resetCounters();

            $this->notifyProgress('🔍 دریافت ویژگی‌های محصول از WooCommerce...');

            // Get total count
            $this->totalCategories = $this->wooCommerceService->getTotalAttributesCount();
            $this->notifyProgress("📦 تعداد کل ویژگی‌ها: {$this->totalCategories}");

            // Fetch all attributes
            $attributes = $this->wooCommerceService->getAllProductAttributes($perPage);

            if (empty($attributes)) {
                $this->notifyProgress('⚠️ هیچ ویژگی‌ای یافت نشد!');
                return $this->getStats();
            }

            $this->notifyProgress("🚀 شروع وارد‌سازی {$this->totalCategories} ویژگی...");

            // Process each attribute
            foreach ($attributes as $index => $attributeData) {
                try {
                    $this->processedCategories = $index + 1;
                    $attributeName = $attributeData['name'] ?? 'نامشخص';

                    $this->notifyProgress("📝 [{$this->processedCategories}/{$this->totalCategories}] در حال پردازش: {$attributeName}");

                    $this->importSingleProductFeature($attributeData);

                    // Small delay between imports
                    usleep(100000); // 0.1 second

                } catch (Exception $e) {
                    Log::error('Failed to import product feature', [
                        'woo_id' => $attributeData['id'] ?? null,
                        'name' => $attributeData['name'] ?? null,
                        'error' => $e->getMessage(),
                    ]);
                    $this->failed++;
                    $this->notifyProgress("   ✗ خطا: " . ($attributeData['name'] ?? 'نامشخص'));
                }
            }

            $this->notifyProgress('✅ وارد‌سازی ویژگی‌ها با موفقیت کامل شد!');

            Log::info('Product features import completed', [
                'total' => $this->created + $this->updated + $this->skipped,
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
                'skipped' => $this->skipped,
            ]);

            return [
                'success' => true,
                'total' => $this->created + $this->updated + $this->skipped,
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
                'skipped' => $this->skipped,
            ];

        } catch (Exception $e) {
            Log::error('Product features import failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->notifyProgress('❌ خطا در وارد‌سازی ویژگی‌ها!', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'created' => $this->created,
                'updated' => $this->updated,
                'failed' => $this->failed,
            ];
        }
    }

    /**
     * Import a single product feature (attribute)
     */
    protected function importSingleProductFeature(array $attributeData): ?ProductFeature
    {
        $wooId = $attributeData['id'];
        $name = $attributeData['name'];
        $slug = $this->sanitizeSlug($attributeData['slug']);

        Log::info('Importing product feature', [
            'woo_id' => $wooId,
            'name' => $name,
            'slug' => $slug,
        ]);

        // Ensure unique slug
        $uniqueSlug = $this->ensureUniqueFeatureSlug($slug);

        // Fetch attribute terms (options) from WooCommerce
        $this->notifyProgress("   └─ دریافت گزینه‌ها برای: {$name}");
        $terms = $this->wooCommerceService->getAllAttributeTerms($wooId);

        // Transform terms to options array
        $options = $this->transformTermsToOptions($terms);

        // Prepare feature data
        $data = [
            'name' => $name,
            'slug' => $uniqueSlug,
            'description' => '', // As per your requirement
            'type' => 'multiselect', // As per your requirement
            'options' => $options,
            'is_filterable' => false, // As per your requirement
            'is_required' => false, // As per your requirement
            'is_active' => true, // As per your requirement
            'order' => $attributeData['order_by'] === 'menu_order' ? 0 : 999,
        ];

        // Create or update feature
        $feature = ProductFeature::updateOrCreate(
            ['slug' => $uniqueSlug],
            $data
        );

        $wasRecentlyCreated = $feature->wasRecentlyCreated;

        if ($wasRecentlyCreated) {
            $this->created++;
            $this->notifyProgress("   ✓ ایجاد شد: {$name} (با " . count($options) . " گزینه)");
            Log::info('Product feature created', [
                'id' => $feature->id,
                'name' => $feature->name,
                'slug' => $feature->slug,
                'options_count' => count($options),
            ]);
        } else {
            $this->updated++;
            $this->notifyProgress("   ↻ به‌روز شد: {$name} (با " . count($options) . " گزینه)");
            Log::info('Product feature updated', [
                'id' => $feature->id,
                'name' => $feature->name,
                'options_count' => count($options),
            ]);
        }

        return $feature;
    }

    /**
     * Transform WooCommerce terms to ProductFeature options format
     */
    protected function transformTermsToOptions(array $terms): array
    {
        if (empty($terms)) {
            return [];
        }

        $options = [];

        foreach ($terms as $term) {
            $termName = $term['name'] ?? '';
            $termSlug = $term['slug'] ?? '';

            if (empty($termName)) {
                continue;
            }

            // Sanitize and ensure unique slug
            $sanitizedSlug = $this->sanitizeSlug($termSlug);

            // URL decode Persian characters
            $sanitizedSlug = urldecode($sanitizedSlug);

            // If slug is still URL encoded or invalid, generate from name
            if (empty($sanitizedSlug) || preg_match('/%[0-9a-f]{2}/i', $sanitizedSlug)) {
                $sanitizedSlug = makePersianSlug($termName);
            }

            $options[] = [
                'name' => $termName,
                'slug' => $sanitizedSlug,
                'description' => $term['description'] ?? '',
            ];
        }

        return $options;
    }

    /**
     * Ensure feature slug is unique
     */
    protected function ensureUniqueFeatureSlug(string $slug, int $attempt = 0): string
    {
        $testSlug = $attempt > 0 ? "{$slug}-{$attempt}" : $slug;

        if (ProductFeature::where('slug', $testSlug)->exists()) {
            return $this->ensureUniqueFeatureSlug($slug, $attempt + 1);
        }

        return $testSlug;
    }

    /**
     * Reset counters for new import
     */
    protected function resetCounters(): void
    {
        $this->created = 0;
        $this->updated = 0;
        $this->failed = 0;
        $this->skipped = 0;
        $this->processedCategories = 0;
        $this->totalCategories = 0;
    }
}
