<?php

namespace App\Services;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class CategoryService
{
    public function all(): Collection
    {
        return Category::with('subCategories')->withCount('products')->orderBy('id')->get();
    }

    public function find(int $id): Category
    {
        return Category::findOrFail($id);
    }

    public function findSub(int $id): SubCategory
    {
        return SubCategory::findOrFail($id);
    }

    /** With a parent `category_id` this creates a sub-category, otherwise a top-level category. */
    public function create(array $data): Category|SubCategory
    {
        return filled($data['category_id'] ?? null)
            ? SubCategory::create($data)
            : Category::create(Arr::except($data, 'category_id'));
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category;
    }

    public function updateSub(SubCategory $sub, array $data): SubCategory
    {
        $sub->update($data);

        return $sub;
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }

    public function deleteSub(SubCategory $sub): void
    {
        $sub->delete();
    }
}
