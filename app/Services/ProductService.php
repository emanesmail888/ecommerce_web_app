<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductProperty;
use App\Models\SubCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

/** Admin product management. Images are stored as WebP via ImageService. */
class ProductService
{
    public function __construct(private ImageService $images)
    {
    }

    public function paginate(?string $search = null, ?int $categoryId = null): LengthAwarePaginator
    {
        return Product::query()
            ->with(['category:id,name,name_ar', 'subCategory:id,name,name_ar'])
            ->when($search, fn ($q) => $q->where(fn ($w) => $w
                ->where('pro_name', 'like', "%{$search}%")
                ->orWhere('pro_name_ar', 'like', "%{$search}%")
                ->orWhere('pro_code', 'like', "%{$search}%")))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();
    }

    public function categoryOptions(): Collection
    {
        return Category::orderBy('name')->get(['id', 'name', 'name_ar']);
    }

    public function subCategoryOptions(): Collection
    {
        return SubCategory::orderBy('name')->get(['id', 'name', 'name_ar', 'category_id']);
    }

    public function find(int $id): Product
    {
        return Product::with(['properties', 'images'])->findOrFail($id);
    }

    public function create(array $data): Product
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->images->store($data['image'], 'products');
        }

        $gallery = $data['images'] ?? [];
        unset($data['images']);
        $data['new_arrival'] = (bool) ($data['new_arrival'] ?? false);

        $product = Product::create($data);
        $this->addImages($product, $gallery);

        return $product;
    }

    public function update(Product $product, array $data): Product
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $this->images->delete('products', $product->image);
            $data['image'] = $this->images->store($data['image'], 'products');
        } else {
            unset($data['image']);
        }

        $gallery = $data['images'] ?? [];
        unset($data['images']);
        $data['new_arrival'] = (bool) ($data['new_arrival'] ?? false);
        $product->update($data);
        $this->addImages($product, $gallery);

        return $product;
    }

    public function updateImage(Product $product, UploadedFile $image): void
    {
        $this->images->delete('products', $product->image);
        $product->update(['image' => $this->images->store($image, 'products')]);
    }

    public function delete(Product $product): void
    {
        $this->images->delete('products', $product->image);
        foreach ($product->images()->pluck('image') as $file) {
            $this->images->delete('products', $file);
        }
        $product->delete(); // gallery rows are removed by the FK cascade
    }

    /* ---------------- gallery ---------------- */

    /** @param UploadedFile[] $files */
    public function addImages(Product $product, array $files): void
    {
        $next = (int) $product->images()->max('sort_order') + 1;

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $product->images()->create([
                    'image' => $this->images->store($file, 'products'),
                    'sort_order' => $next++,
                ]);
            }
        }

        $product->touch(); // flushes the catalog cache
    }

    public function findImage(int $id): ProductImage
    {
        return ProductImage::findOrFail($id);
    }

    public function deleteImage(ProductImage $image): void
    {
        $this->images->delete('products', $image->image);
        $image->delete();
        Product::whereKey($image->product_id)->first()?->touch();
    }

    /** Swap a gallery photo with the main photo. */
    public function makeMainImage(ProductImage $image): void
    {
        $product = Product::findOrFail($image->product_id);
        [$product->image, $image->image] = [$image->image, $product->image];

        if ($image->image) {
            $image->save();
        } else {
            $image->delete(); // product had no main photo
        }
        $product->save();
    }

    public function setSalePrice(Product $product, ?int $salePrice): void
    {
        $product->update(['spl_price' => $salePrice ?: null]);
    }

    /* ---------------- sizes / colors ---------------- */

    public function findProperty(int $id): ProductProperty
    {
        return ProductProperty::with('product')->findOrFail($id);
    }

    public function storeProperty(array $data): ProductProperty
    {
        return ProductProperty::create($data);
    }

    public function updateProperty(ProductProperty $property, array $data): ProductProperty
    {
        $property->update($data);

        return $property;
    }

    public function deleteProperty(ProductProperty $property): void
    {
        $property->delete();
    }
}
