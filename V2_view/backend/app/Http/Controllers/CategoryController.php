<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::withCount('announcements')->orderBy('cat')->orderBy('sub_cat')->paginate(10);

        return view('pages.category.index', compact('category'));
    }

    public function create()
    {
        return view('pages.category.create', ['groups' => Category::GROUPS, 'labels' => Category::GROUP_LABELS]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('show_category')->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function edit(string $id)
    {
        return view('pages.category.edit', [
            'category' => Category::findOrFail($id),
            'groups' => Category::GROUPS,
            'labels' => Category::GROUP_LABELS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        Category::findOrFail($id)->update($this->validated($request));

        return redirect()->route('show_category')->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy(string $id)
    {
        $category = Category::withCount('announcements')->findOrFail($id);

        if ($category->announcements_count > 0) {
            return redirect()->route('show_category')
                ->with('error', 'Impossible de supprimer une catégorie qui contient des annonces.');
        }

        $category->delete();

        return redirect()->route('show_category')->with('success', 'Catégorie supprimée avec succès.');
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
