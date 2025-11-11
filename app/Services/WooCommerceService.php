<?php
// app/Services/WooCommerceService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class WooCommerceService
{
    protected string $baseUrl;
    protected string $consumerKey;
    protected string $consumerSecret;
    protected string $version;
    protected bool $verifySsl;
    protected int $timeout;
    protected int $maxRetries;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('woocommerce.api.url'), '/');
        $this->consumerKey = config('woocommerce.api.consumer_key');
        $this->consumerSecret = config('woocommerce.api.consumer_secret');
        $this->version = config('woocommerce.api.version');
        $this->verifySsl = config('woocommerce.api.verify_ssl');
        $this->timeout = config('woocommerce.api.timeout');
        $this->maxRetries = config('woocommerce.import.max_retries');

        $this->validateCredentials();
    }

    /**
     * Validate API credentials
     */
    protected function validateCredentials(): void
    {
        if (empty($this->consumerKey) || empty($this->consumerSecret)) {
            throw new Exception('WooCommerce API credentials are not configured. Check your .env file.');
        }
    }

    /**
     * Build full API URL
     */
    protected function buildUrl(string $endpoint): string
    {
        return sprintf(
            '%s/wp-json/%s/%s',
            $this->baseUrl,
            $this->version,
            ltrim($endpoint, '/')
        );
    }

    /**
     * Make HTTP request with retry logic
     */
    protected function makeRequest(string $method, string $endpoint, array $params = []): array
    {
        $url = $this->buildUrl($endpoint);
        $attempt = 0;

        while ($attempt < $this->maxRetries) {
            try {
                $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
                    ->timeout($this->timeout)
                    ->when(!$this->verifySsl, fn($http) => $http->withoutVerifying())
                    ->{strtolower($method)}($url, $params);

                if ($response->successful()) {
                    return [
                        'success' => true,
                        'data' => $response->json(),
                        'headers' => $response->headers(),
                        'status' => $response->status(),
                    ];
                }

                // Handle HTTP errors
                Log::warning("WooCommerce API Error (Attempt {$attempt})", [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                if ($response->status() >= 500) {
                    // Server error - retry
                    $attempt++;
                    sleep(2 ** $attempt); // Exponential backoff
                    continue;
                }

                // Client error - don't retry
                return [
                    'success' => false,
                    'data' => [],
                    'error' => $response->json()['message'] ?? 'Unknown error',
                    'status' => $response->status(),
                ];
            } catch (Exception $e) {
                Log::error("WooCommerce API Exception (Attempt {$attempt})", [
                    'endpoint' => $endpoint,
                    'message' => $e->getMessage(),
                ]);

                $attempt++;
                if ($attempt >= $this->maxRetries) {
                    return [
                        'success' => false,
                        'data' => [],
                        'error' => $e->getMessage(),
                        'status' => 0,
                    ];
                }
                sleep(2 ** $attempt);
            }
        }

        return [
            'success' => false,
            'data' => [],
            'error' => 'Max retries exceeded',
            'status' => 0,
        ];
    }

    /**
     * Get product categories with pagination
     */
    public function getProductCategories(int $page = 1, int $perPage = 10, array $additionalParams = []): array
    {
        $params = array_merge([
            'page' => $page,
            'per_page' => min($perPage, 100), // WooCommerce max is 100
            'orderby' => 'id',
            'order' => 'asc',
            'hide_empty' => false,
        ], $additionalParams);

        return $this->makeRequest('GET', 'products/categories', $params);
    }

    /**
     * Get all product categories (handles pagination automatically)
     */
    public function getAllProductCategories(int $perPage = 10): array
    {
        $allCategories = [];
        $page = 1;
        $totalPages = 1;

        do {
            $response = $this->getProductCategories($page, $perPage);

            if (!$response['success']) {
                Log::error('Failed to fetch categories', ['response' => $response]);
                break;
            }

            $allCategories = array_merge($allCategories, $response['data']);

            // Get total pages from headers
            $totalPages = (int) ($response['headers']['X-WP-TotalPages'][0] ?? 1);
            $page++;

            // Small delay to avoid rate limiting
            if ($page <= $totalPages) {
                sleep(config('woocommerce.import.delay_between_batches', 1));
            }
        } while ($page <= $totalPages);

        return $allCategories;
    }

    /**
     * Get single product category by ID
     */
    public function getProductCategory(int $id): array
    {
        return $this->makeRequest('GET', "products/categories/{$id}");
    }

    /**
     * Get all categories by parent ID
     */
    public function getCategoriesByParent(int $parentId = 0, int $perPage = 100): array
    {
        $page = 1;
        $allCategories = [];

        do {
            $response = $this->makeRequest('GET', 'products/categories', [
                'parent' => $parentId,
                'per_page' => min($perPage, 100), // WooCommerce max is 100
                'page' => $page,
                'orderby' => 'id',
                'order' => 'asc',
                'hide_empty' => false, // Set to true if you only want categories with products
            ]);

            // Check if request was successful
            if (!$response['success']) {
                Log::error('Failed to fetch categories by parent', [
                    'parent_id' => $parentId,
                    'page' => $page,
                    'error' => $response['error'] ?? 'Unknown error',
                ]);
                break;
            }

            // Ensure data exists and is an array
            $categories = $response['data'] ?? [];

            if (!is_array($categories)) {
                Log::warning('Unexpected response format', [
                    'parent_id' => $parentId,
                    'response' => $response,
                ]);
                break;
            }

            $allCategories = array_merge($allCategories, $categories);

            // Get total pages from headers
            $totalPages = (int) ($response['headers']['X-WP-TotalPages'][0] ?? 1);

            Log::debug('Fetched page', [
                'parent_id' => $parentId,
                'page' => $page,
                'total_pages' => $totalPages,
                'count' => count($categories),
            ]);

            $page++;

            // Small delay between requests
            if ($page <= $totalPages) {
                sleep(config('woocommerce.import.delay_between_batches', 1));
            }
        } while ($page <= $totalPages && !empty($categories));

        return $allCategories;
    }

    /**
     * Test API connection
     */
    public function testConnection(): bool
    {
        $response = $this->makeRequest('GET', 'products/categories', ['per_page' => 1]);
        return $response['success'];
    }

    /**
     * Get total categories count
     */
    public function getTotalCategoriesCount(): int
    {
        $response = $this->makeRequest('GET', 'products/categories', [
            'per_page' => 1,
            'page' => 1,
        ]);

        if (!$response['success']) {
            return 0;
        }

        return (int) ($response['headers']['X-WP-Total'][0] ?? 0);
    }

    /**
     * Get all product attributes
     */
    public function getProductAttributes(int $page = 1, int $perPage = 100): array
    {
        $params = [
            'page' => $page,
            'per_page' => min($perPage, 100),
        ];

        return $this->makeRequest('GET', 'products/attributes', $params);
    }

    /**
     * Get all product attributes (handles pagination)
     */
    public function getAllProductAttributes(int $perPage = 100): array
    {
        $allAttributes = [];
        $page = 1;
        $totalPages = 1;

        do {
            $response = $this->getProductAttributes($page, $perPage);

            if (!$response['success']) {
                Log::error('Failed to fetch attributes', ['response' => $response]);
                break;
            }

            $allAttributes = array_merge($allAttributes, $response['data']);

            // Get total pages from headers
            $totalPages = (int) ($response['headers']['X-WP-TotalPages'][0] ?? 1);
            $page++;

            // Small delay to avoid rate limiting
            if ($page <= $totalPages) {
                sleep(config('woocommerce.import.delay_between_batches', 1));
            }
        } while ($page <= $totalPages);

        return $allAttributes;
    }

    /**
     * Get single product attribute by ID
     */
    public function getProductAttribute(int $id): array
    {
        return $this->makeRequest('GET', "products/attributes/{$id}");
    }

    /**
     * Get attribute terms (options) for a specific attribute
     */
    public function getAttributeTerms(int $attributeId, int $page = 1, int $perPage = 100): array
    {
        $params = [
            'page' => $page,
            'per_page' => min($perPage, 100),
            'orderby' => 'name',
            'order' => 'asc',
        ];

        return $this->makeRequest('GET', "products/attributes/{$attributeId}/terms", $params);
    }

    /**
     * Get all terms for a specific attribute (handles pagination)
     */
    public function getAllAttributeTerms(int $attributeId, int $perPage = 100): array
    {
        $allTerms = [];
        $page = 1;
        $totalPages = 1;

        do {
            $response = $this->getAttributeTerms($attributeId, $page, $perPage);

            if (!$response['success']) {
                Log::error('Failed to fetch attribute terms', [
                    'attribute_id' => $attributeId,
                    'response' => $response
                ]);
                break;
            }

            $allTerms = array_merge($allTerms, $response['data']);

            // Get total pages from headers
            $totalPages = (int) ($response['headers']['X-WP-TotalPages'][0] ?? 1);
            $page++;

            // Small delay to avoid rate limiting
            if ($page <= $totalPages) {
                sleep(config('woocommerce.import.delay_between_batches', 1));
            }
        } while ($page <= $totalPages);

        return $allTerms;
    }

    /**
     * Get total product attributes count
     */
    public function getTotalAttributesCount(): int
    {
        $response = $this->makeRequest('GET', 'products/attributes', [
            'per_page' => 1,
            'page' => 1,
        ]);

        if (!$response['success']) {
            return 0;
        }
        return (int) ($response['headers']['x-wp-total'][0] ?? 0);
    }

    /**
     * Get total terms count for an attribute
     */
    public function getTotalAttributeTermsCount(int $attributeId): int
    {
        $response = $this->makeRequest('GET', "products/attributes/{$attributeId}/terms", [
            'per_page' => 1,
            'page' => 1,
        ]);

        if (!$response['success']) {
            return 0;
        }

        return (int) ($response['headers']['X-WP-Total'][0] ?? 0);
    }
}
