<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Public: all sub categories plus the main groups used by the navigation.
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

    public function show(string $id)
    {
        return response()->json(['category' => Category::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return response()->json(['message' => 'Catégorie ajoutée avec succès.', 'category' => $category], 201);
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($this->validated($request));

        return response()->json(['message' => 'Catégorie mise à jour avec succès.', 'category' => $category]);
    }

    public function destroy(string $id)
    {
        $category = Category::withCount('announcements')->findOrFail($id);

        if ($category->announcements_count > 0) {
            return response()->json(['message' => 'Impossible de supprimer une catégorie qui contient des annonces.'], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Catégorie supprimée avec succès.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'cat' => ['required', Rule::in(array_values(Category::GROUPS))],
            'sub_cat' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);
    }
}
