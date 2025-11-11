<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductProductFeaturePivot extends Pivot
{
    protected $table = 'product_product_feature';

    // ✅ Cast selected_values to array for PHP, JSON for DB
    protected $casts = [
        'selected_values' => 'array',
    ];

    public $incrementing = true;
}
