<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'status', 'shipping_cost', 'total_price', 'shipping_address'])]
class Order extends Model
{
    public const FREE_SHIPPING_FROM = 15000;

    public const SHIPPING_FEE = 1490;

    public const STATUS_PROCESSING = 'feldolgozás alatt';

    public const STATUS_SHIPPING = 'szállítás alatt';

    public const STATUS_DELIVERED = 'kézbesítve';

    public const STATUS_CANCELLED = 'lemondva';

    public const STATUSES = [
        self::STATUS_PROCESSING,
        self::STATUS_SHIPPING,
        self::STATUS_DELIVERED,
        self::STATUS_CANCELLED,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
