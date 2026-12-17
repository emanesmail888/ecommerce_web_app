<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddProductPropertiesRequest;
use App\Http\Requests\AddSaleRequest;
use App\Http\Requests\EditProductPropertiesRequest;
use App\Http\Requests\ImageUploadRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductService $products)
    {
    }

    public function index(Request $request): View
    {
        return view('admin.product.index', [
            'products' => $this->products->paginate($request->query('q'), $request->integer('category') ?: null),
            'categories' => $this->products->categoryOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product.form', [
            'product' => null,
            'categories' => $this->products->categoryOptions(),
            'subCategories' => $this->products->subCategoryOptions(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = $this->products->create($request->validated());

        return redirect()->route('product.edit', $product->id)->with('success', __('Product created successfully!'));
    }

    public function show(int $id): RedirectResponse
    {
        return redirect()->route('product.edit', $id);
    }

    public function edit(int $id): View
    {
        return view('admin.product.form', [
            'product' => $this->products->find($id),
            'categories' => $this->products->categoryOptions(),
            'subCategories' => $this->products->subCategoryOptions(),
        ]);
    }

    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        $this->products->update($this->products->find($id), $request->validated());

        return redirect()->route('product.edit', $id)->with('success', __('Product updated successfully!'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->products->delete($this->products->find($id));

        return redirect()->route('product.index')->with('success', __('Product deleted successfully!'));
    }

    /** AJAX from the products table. */
    public function addSale(AddSaleRequest $request, int $id): JsonResponse
    {
        $this->products->setSalePrice($this->products->find($id), $request->validated('spl_price'));

        return response()->json(['message' => __('Sale price saved.')]);
    }

    /* ---------------- sizes / colors ---------------- */

    public function addProperty(int $id): View
    {
        return view('admin.product.property', ['product' => $this->products->find($id), 'property' => null]);
    }

    public function editProperty(int $id): View
    {
        $property = $this->products->findProperty($id);

        return view('admin.product.property', ['product' => $property->product, 'property' => $property]);
    }

    public function storeProductProperty(AddProductPropertiesRequest $request): RedirectResponse
    {
        $property = $this->products->storeProperty($request->validated());

        return redirect()->route('product.edit', $property->product_id)->with('success', __('Variant added.'));
    }

    public function updateProductProperty(EditProductPropertiesRequest $request, int $id): RedirectResponse
    {
        $property = $this->products->updateProperty($this->products->findProperty($id), $request->validated());

        return redirect()->route('product.edit', $property->product_id)->with('success', __('Variant updated.'));
    }

    public function deleteProductProperty(int $id): RedirectResponse
    {
        $property = $this->products->findProperty($id);
        $this->products->deleteProperty($property);

        return redirect()->route('product.edit', $property->product_id)->with('success', __('Variant deleted.'));
    }

    public function deleteImage(int $id): RedirectResponse
    {
        $image = $this->products->findImage($id);
        $this->products->deleteImage($image);

        return redirect()->route('product.edit', $image->product_id)->with('success', __('Image deleted.'));
    }

    public function makeMainImage(int $id): RedirectResponse
    {
        $image = $this->products->findImage($id);
        $productId = $image->product_id;
        $this->products->makeMainImage($image);

        return redirect()->route('product.edit', $productId)->with('success', __('Main image updated.'));
    }

    public function updateProductImage(ImageUploadRequest $request, int $id): RedirectResponse
    {
        $this->products->updateImage($this->products->find($id), $request->file('image'));

        return back()->with('success', __('Image updated and converted to WebP.'));
    }
}
