<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'status', 'subtotal', 'tax', 'total',
        'payment_method', 'payment_status', 'transaction_id', 'paid_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'payment_status' => PaymentStatus::class,
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Order lines (one row per product + size + color). */
    public function items(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_orders')->withPivot('qty', 'total', 'tax', 'price', 'size', 'color');
    }

    public function getPaymentLabelAttribute(): string
    {
        return __(config("payment.gateways.{$this->payment_method}.label", $this->payment_method));
    }
}
