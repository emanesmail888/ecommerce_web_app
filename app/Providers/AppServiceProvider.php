<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductProperty;
use App\Models\ProductReview;
use App\Models\SubCategory;
use App\Services\CatalogCache;
use App\View\Composers\StorefrontComposer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CatalogCache::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Catch N+1 queries and typos while developing.
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        // Flush the catalog cache whenever catalog data changes.
        foreach ([Product::class, Category::class, SubCategory::class, ProductProperty::class, ProductReview::class, ProductImage::class] as $model) {
            $model::saved(fn () => $this->flushCatalog());
            $model::deleted(fn () => $this->flushCatalog());
        }

        View::composer('front.master', StorefrontComposer::class);
    }

    private function flushCatalog(): void
    {
        $this->app->make(CatalogCache::class)->flush();
        Cache::forget('admin:dashboard-stats');
    }
}
