<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory, HasLocalizedAttributes;

    protected $fillable = [
        'pro_name', 'pro_name_ar', 'pro_code', 'pro_price', 'image', 'pro_info', 'pro_info_ar',
        'spl_price', 'category_id', 'sub_category_id', 'stock', 'new_arrival',
    ];

    protected $casts = [
        'pro_price' => 'integer',
        'spl_price' => 'integer',
        'stock' => 'integer',
        'new_arrival' => 'boolean',
    ];

    /* ---------------- relations ---------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'product_orders')->withPivot('qty', 'total', 'tax', 'price', 'size', 'color');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(ProductProperty::class);
    }

    /** Extra gallery photos (the main photo is products.image). */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /** First gallery photo – shown when hovering a product card. */
    public function hoverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany(['sort_order' => 'min', 'id' => 'min']);
    }

    /* ---------------- scopes ---------------- */

    public function scopePriceBetween(Builder $query, $min, $max): Builder
    {
        return $query
            ->when(is_numeric($min), fn ($q) => $q->where('pro_price', '>=', (int) $min))
            ->when(is_numeric($max), fn ($q) => $q->where('pro_price', '<=', (int) $max));
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    /** Only the columns listing cards need – keeps listing queries light. */
    public function scopeForCard(Builder $query): Builder
    {
        $columns = [
            'id', 'pro_name', 'pro_name_ar', 'pro_price', 'spl_price', 'image', 'stock',
            'new_arrival', 'category_id', 'sub_category_id', 'created_at',
        ];

        return $query->select(array_map(fn ($c) => 'products.'.$c, $columns));
    }

    /* ---------------- accessors ---------------- */

    /** Main photo first, then the gallery photos (file names). Needs `images` loaded. */
    public function getGalleryAttribute(): array
    {
        $extra = $this->relationLoaded('images') ? $this->images->pluck('image')->all() : [];

        return array_values(array_filter([$this->image, ...$extra]));
    }

    public function getDisplayNameAttribute(): string
    {
        return (string) $this->localized('pro_name');
    }

    public function getDisplayInfoAttribute(): string
    {
        return (string) $this->localized('pro_info');
    }

    public function getOnSaleAttribute(): bool
    {
        return $this->spl_price > 0 && $this->spl_price < $this->pro_price;
    }

    /** The price the customer actually pays. */
    public function getFinalPriceAttribute(): int
    {
        return $this->on_sale ? (int) $this->spl_price : (int) $this->pro_price;
    }

    public function getDiscountPercentAttribute(): int
    {
        return $this->on_sale ? (int) round(100 - ($this->spl_price / max(1, $this->pro_price)) * 100) : 0;
    }
}
