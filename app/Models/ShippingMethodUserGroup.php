<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * ShippingMethodUserGroup Model (Pivot)
 *
 * @property int $id
 * @property int $shipping_method_id
 * @property int $user_group_id
 * @property float $discount_amount
 * @property string $discount_type
 */
class ShippingMethodUserGroup extends Model
{
    use LogsActivity;

    protected $table = 'shipping_method_user_group';

    protected $fillable = [
        'shipping_method_id',
        'user_group_id',
        'discount_amount',
        'discount_type',
    ];

    protected $casts = [
        'shipping_method_id' => 'integer',
        'user_group_id' => 'integer',
        'discount_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('shipping_method_user_group')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
