<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductProperty;
use App\Models\ProductReview;
use App\Models\Recommend;
use App\Models\SubCategory;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Everything the storefront reads: categories, product listings, product page.
 * Replaces the old HomeService. Hot, rarely-changing data is cached through
 * CatalogCache and flushed automatically when the catalog changes.
 */
class CatalogService
{
    public const SORTS = ['newest', 'price_asc', 'price_desc', 'name'];

    public function __construct(private CatalogCache $cache)
    {
    }

    /* ------------------------------------------------------------------
     | Categories
     * -----------------------------------------------------------------*/

    /** Categories with their sub-categories (menu, sidebar, filters). */
    public function categoryTree(): Collection
    {
        return $this->cache->remember('category-tree', fn () => Category::query()
            ->with(['subCategories' => fn ($q) => $q->orderBy('name')])
            ->withCount('products')
            ->orderBy('id')
            ->get());
    }

    public function findCategory(int $id): Category
    {
        return $this->categoryTree()->firstWhere('id', $id) ?? Category::findOrFail($id);
    }

    public function findSubCategory(int $id): SubCategory
    {
        return SubCategory::with('category')->findOrFail($id);
    }

    /* ------------------------------------------------------------------
     | Listings
     * -----------------------------------------------------------------*/

    public function featured(int $limit = 12): Collection
    {
        return $this->cache->remember("featured:{$limit}", fn () => Product::forCard()->with('hoverImage')
            ->latest('id')
            ->limit($limit)
            ->get());
    }

    public function onSale(int $limit = 8): Collection
    {
        return $this->cache->remember("on-sale:{$limit}", fn () => Product::forCard()->with('hoverImage')
            ->whereNotNull('spl_price')
            ->where('spl_price', '>', 0)
            ->whereColumn('spl_price', '<', 'pro_price')
            ->latest('id')
            ->limit($limit)
            ->get());
    }

    /** min / max product price, used by the price slider. */
    public function priceBounds(): array
    {
        return $this->cache->remember('price-bounds', function () {
            $row = Product::query()->selectRaw('MIN(pro_price) as min, MAX(pro_price) as max')->first();

            return ['min' => (int) ($row->min ?? 0), 'max' => (int) ($row->max ?? 0)];
        });
    }

    /**
     * One query builder for every listing page (shop, category, sub-category,
     * new arrivals, search). Supported filters:
     *   category, sub_category, min, max, sort, q, new
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->query($filters)
            ->paginate((int) config('shop.per_page', 12))
            ->withQueryString();
    }

    private function query(array $filters): Builder
    {
        $query = Product::forCard()->with('hoverImage')
            ->when($filters['category'] ?? null, fn ($q, $id) => $q->where('category_id', $id))
            ->when($filters['sub_category'] ?? null, fn ($q, $id) => $q->where('sub_category_id', $id))
            ->when(! empty($filters['new']), fn ($q) => $q->where('new_arrival', true))
            ->priceBetween($filters['min'] ?? null, $filters['max'] ?? null);

        if (filled($filters['q'] ?? null)) {
            $this->applySearch($query, trim($filters['q']));
        }

        return match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('pro_price'),
            'price_desc' => $query->orderByDesc('pro_price'),
            'name' => $query->orderBy('pro_name'),
            default => $query->orderByDesc('id'),
        };
    }

    private function applySearch(Builder $query, string $term): void
    {
        $like = '%'.addcslashes($term, '%_\\').'%';

        $query->where(function (Builder $q) use ($term, $like) {
            // FULLTEXT index (MySQL / MariaDB) – falls back to LIKE on other drivers.
            if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true) && mb_strlen($term) >= 3) {
                $q->whereFullText(['pro_name', 'pro_info', 'pro_name_ar', 'pro_info_ar'], $term.'*', ['mode' => 'boolean']);
            } else {
                $q->where('pro_info', 'like', $like)->orWhere('pro_info_ar', 'like', $like);
            }

            $q->orWhere('pro_name', 'like', $like)->orWhere('pro_name_ar', 'like', $like);
        });
    }

    /* ------------------------------------------------------------------
     | Product page
     * -----------------------------------------------------------------*/

    /** Cached product + variants + rating summary + related products. */
    public function productPage(int $id): array
    {
        return $this->cache->remember("product:{$id}", function () use ($id) {
            $product = Product::with(['category', 'subCategory', 'images'])->findOrFail($id);

            $variants = ProductProperty::query()
                ->where('product_id', $id)
                ->orderBy('size')
                ->get(['id', 'size', 'color', 'product_price'])
                ->groupBy('size');

            $rating = ProductReview::query()
                ->where('product_id', $id)
                ->selectRaw('COUNT(*) as total, AVG(rate) as average')
                ->first();

            $related = Product::forCard()->with('hoverImage')
                ->where('sub_category_id', $product->sub_category_id)
                ->whereKeyNot($id)
                ->inRandomOrder()
                ->limit(4)
                ->get();

            if ($related->count() < 4) {
                $related = $related->merge(
                    Product::forCard()->with('hoverImage')
                        ->where('category_id', $product->category_id)
                        ->whereKeyNot($id)
                        ->whereNotIn('id', $related->pluck('id'))
                        ->limit(4 - $related->count())
                        ->get()
                );
            }

            return [
                'product' => $product,
                'variants' => $variants,
                'reviewsCount' => (int) $rating->total,
                'averageRating' => round((float) $rating->average, 1),
                'related' => $related,
            ];
        });
    }

    public function reviews(int $productId): LengthAwarePaginator
    {
        return ProductReview::with('user:id,name,avatar')
            ->where('product_id', $productId)
            ->latest()
            ->paginate(5, ['*'], 'reviews_page');
    }

    /** Colors + prices available for one size (AJAX on the product page). */
    public function variantsForSize(int $productId, string $size): Collection
    {
        return ProductProperty::query()
            ->where('product_id', $productId)
            ->where('size', $size)
            ->get(['color', 'product_price'])
            ->map(fn ($p) => ['color' => $p->color, 'price' => $p->product_price, 'price_label' => money($p->product_price)]);
    }

    public function isWishlisted(?User $user, int $productId): bool
    {
        return $user !== null
            && Wishlist::where('user_id', $user->id)->where('pro_id', $productId)->exists();
    }

    /** Remember that a signed-in user looked at a product (one row per pair, with a counter). */
    public function trackView(?User $user, int $productId): void
    {
        if (! $user) {
            return;
        }

        $row = Recommend::firstOrNew(['user_id' => $user->id, 'product_id' => $productId]);
        $row->views = $row->exists ? $row->views + 1 : 1;
        $row->save();
    }

    public function recentlyViewed(?User $user, int $exceptId, int $limit = 4): Collection
    {
        if (! $user) {
            return collect();
        }

        return Product::forCard()->with('hoverImage')
            ->join('recommends', 'recommends.product_id', '=', 'products.id')
            ->where('recommends.user_id', $user->id)
            ->where('products.id', '!=', $exceptId)
            ->orderByDesc('recommends.updated_at')
            ->limit($limit)
            ->get();
    }
}
