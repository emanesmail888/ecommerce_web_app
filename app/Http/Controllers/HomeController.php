<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** Storefront pages. All data access goes through CatalogService. */
class HomeController extends Controller
{
    public function __construct(private CatalogService $catalog)
    {
    }

    public function index(): View
    {
        return view('front.home', [
            'featured' => $this->catalog->featured(10),
            'onSale' => $this->catalog->onSale(8),
            'categories' => $this->catalog->categoryTree(),
        ]);
    }

    /** /shop – all products with price / sort filters (AJAX aware). */
    public function shop(Request $request): View
    {
        return $this->listing($request, [], __('Shop'));
    }

    /** /items/{id} – one category. */
    public function showProducts(Request $request, int $id): View
    {
        $category = $this->catalog->findCategory($id);

        return $this->listing($request, ['category' => $id], $category->display_name, $category);
    }

    /** /products/{id} – one sub-category. */
    public function filter(Request $request, int $id): View
    {
        $sub = $this->catalog->findSubCategory($id);

        return $this->listing($request, ['sub_category' => $id], $sub->display_name, $sub->category, $sub);
    }

    public function newArrival(Request $request): View
    {
        return $this->listing($request, ['new' => true], __('New arrivals'));
    }

    public function search(Request $request): View
    {
        $request->validate(['query' => 'nullable|string|max:100']);

        $title = filled($request->input('query'))
            ? __('Results for ":query"', ['query' => $request->input('query')])
            : __('Search');

        return $this->listing($request, ['q' => $request->input('query')], $title);
    }

    public function product_details(int $id): View
    {
        $data = $this->catalog->productPage($id);
        $user = Auth::user();

        $this->catalog->trackView($user, $id);

        return view('front.product_details', $data + [
            'reviews' => $this->catalog->reviews($id),
            'isWishlisted' => $this->catalog->isWishlisted($user, $id),
            'recentlyViewed' => $this->catalog->recentlyViewed($user, $id),
        ]);
    }

    /** AJAX: colors + prices for a size. Returns JSON (the old version echoed raw HTML). */
    public function selectSize(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product' => 'required|integer',
            'size' => 'required|string|max:20',
        ]);

        return response()->json($this->catalog->variantsForSize((int) $data['product'], $data['size']));
    }

    public function contact(): View
    {
        return view('front.contact');
    }

    private function listing(Request $request, array $scope, string $title, $category = null, $subCategory = null): View
    {
        $filters = $scope + $request->only(['min', 'max', 'sort']);
        $products = $this->catalog->paginate($filters);

        // AJAX filter / pagination: return only the grid.
        if ($request->ajax()) {
            return view('front.partials.product-grid', compact('products'));
        }

        return view('front.shop', [
            'products' => $products,
            'title' => $title,
            'categories' => $this->catalog->categoryTree(),
            'bounds' => $this->catalog->priceBounds(),
            'currentCategory' => $category,
            'currentSub' => $subCategory,
            'sorts' => CatalogService::SORTS,
        ]);
    }
}
