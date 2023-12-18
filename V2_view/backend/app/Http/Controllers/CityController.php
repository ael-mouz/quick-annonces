<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index()
    {
        $city = City::withCount('announcements')->orderBy('name')->paginate(10);

        return view('pages.city.index', compact('city'));
    }

    public function create()
    {
        return view('pages.city.create');
    }

    public function store(Request $request)
    {
        City::create($this->validated($request));

        return redirect()->route('show_city')->with('success', 'Ville ajoutée avec succès.');
    }

    public function edit(string $id)
    {
        return view('pages.city.edit', ['city' => City::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $city = City::findOrFail($id);
        $city->update($this->validated($request, $city->id));

        return redirect()->route('show_city')->with('success', 'Ville mise à jour avec succès.');
    }

    public function destroy(string $id)
    {
        $city = City::withCount('announcements')->findOrFail($id);

        if ($city->announcements_count > 0) {
            return redirect()->route('show_city')
                ->with('error', 'Impossible de supprimer une ville qui contient des annonces.');
        }

        $city->delete();

        return redirect()->route('show_city')->with('success', 'Ville supprimée avec succès.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('city', 'name')->ignore($ignoreId)],
            'zip_code' => 'required|integer|min:0',
        ]);
    }
}
