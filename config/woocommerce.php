<?php
// config/woocommerce.php

return [
    'api' => [
        'url' => env('WOOCOMMERCE_URL', 'https://avaneed.com'),
        'consumer_key' => env('WOOCOMMERCE_CONSUMER_KEY'),
        'consumer_secret' => env('WOOCOMMERCE_CONSUMER_SECRET'),
        'version' => env('WOOCOMMERCE_API_VERSION', 'wc/v3'),
        'verify_ssl' => env('WOOCOMMERCE_VERIFY_SSL', false),
        'timeout' => env('WOOCOMMERCE_TIMEOUT', 30),
    ],

    'import' => [
        'batch_size' => env('WOOCOMMERCE_BATCH_SIZE', 10),
        'delay_between_batches' => env('WOOCOMMERCE_DELAY', 1), // seconds
        'max_retries' => env('WOOCOMMERCE_MAX_RETRIES', 3),
        'media_collection' => 'product_category_images',
    ],

    'mapping' => [
        // WooCommerce field => Laravel field
        'category' => [
            'id' => 'woo_id', // Store original WooCommerce ID
            'name' => 'name',
            'slug' => 'slug',
            'description' => 'description',
            'parent' => 'parent_id',
            'image' => 'image',
        ],
    ],
];
