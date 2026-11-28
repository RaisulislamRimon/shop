<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'email',
        'phone',
        'address',
        'city',
        'notes',
        'subtotal',
        'shipping_total',
        'tax_total',
        'tax_rate',
        'total',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (blank($order->order_number)) {
                $order->order_number = static::nextOrderNumber();
            }
        });
    }

    /**
     * Generate a human-readable, unique order number (SHP-YYYYMMDD-XXXXXX).
     */
    public static function nextOrderNumber(): string
    {
        do {
            $number = 'SHP-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (static::query()->where('order_number', $number)->exists());

        return $number;
    }

    public function displayNumber(): string
    {
        return $this->order_number ?: '#'.$this->getKey();
    }

    /**
     * The stored totals in the same shape as App\Services\OrderCalculator.
     *
     * @return array{subtotal: float, shipping: float, tax: float, tax_rate: float, total: float, tax_included: bool}
     */
    public function summary(): array
    {
        return [
            'subtotal' => (float) $this->subtotal,
            'shipping' => (float) $this->shipping_total,
            'tax' => (float) $this->tax_total,
            'tax_rate' => (float) $this->tax_rate,
            'total' => (float) $this->total,
            'tax_included' => (bool) config('shop.tax.included', false),
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
