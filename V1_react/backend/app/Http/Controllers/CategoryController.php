<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

/**
 * @tags Catégories
 */
class CategoryController extends Controller
{
    /**
     * List categories
     *
     * Every sub category with its number of ads, plus the 6 main groups used by the navigation
     * (`slug` is the value to pass as `group` when listing ads).
     *
     * @unauthenticated
     */
    public function index()
    {
        return response()->json([
            'categories' => Category::withCount('announcements')->orderBy('cat')->orderBy('sub_cat')->get(),
            'groups' => collect(Category::GROUPS)->map(fn ($value, $slug) => [
                'slug' => $slug,
                'value' => $value,
                'label' => Category::GROUP_LABELS[$slug],
            ])->values(),
        ]);
    }

    /**
     * Show a category (admin)
     */
    public function show(string $id)
    {
        return response()->json(['category' => Category::findOrFail($id)]);
    }

    /**
     * Add a category (admin)
     */
    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return response()->json(['message' => 'Catégorie ajoutée avec succès.', 'category' => $category], 201);
    }

    /**
     * Edit a category (admin)
     */
    public function update(CategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->validated());

        return response()->json(['message' => 'Catégorie mise à jour avec succès.', 'category' => $category]);
    }

    /**
     * Delete a category (admin)
     *
     * Refused with 422 while the category still has ads.
     */
    public function destroy(string $id)
    {
        $category = Category::withCount('announcements')->findOrFail($id);

        if ($category->announcements_count > 0) {
            return response()->json(['message' => 'Impossible de supprimer une catégorie qui contient des annonces.'], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Catégorie supprimée avec succès.']);
    }
}
