<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categories)
    {
    }

    public function index(): View
    {
        return view('admin.category.index', ['categories' => $this->categories->all(), 'editing' => null]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('category.index');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->categories->create($request->validated());

        return redirect()->route('category.index')->with('success', __('Category has been created successfully.'));
    }

    public function show(int $id): RedirectResponse
    {
        return redirect()->route('category.edit', $id);
    }

    /** ?type=sub edits a sub-category, otherwise a category. */
    public function edit(Request $request, int $id): View
    {
        $editing = $request->query('type') === 'sub'
            ? $this->categories->findSub($id)
            : $this->categories->find($id);

        return view('admin.category.index', ['categories' => $this->categories->all(), 'editing' => $editing]);
    }

    public function update(UpdateCategoryRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        if ($request->query('type') === 'sub') {
            $this->categories->updateSub($this->categories->findSub($id), $data);
        } else {
            unset($data['category_id']);
            $this->categories->update($this->categories->find($id), $data);
        }

        return redirect()->route('category.index')->with('success', __('Category has been updated successfully.'));
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $request->query('type') === 'sub'
            ? $this->categories->deleteSub($this->categories->findSub($id))
            : $this->categories->delete($this->categories->find($id));

        return redirect()->route('category.index')->with('success', __('Category deleted successfully!'));
    }
}
