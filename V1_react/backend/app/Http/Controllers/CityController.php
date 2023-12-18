<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index()
    {
        return response()->json(['cities' => City::withCount('announcements')->orderBy('name')->get()]);
    }

    public function show(string $id)
    {
        return response()->json(['city' => City::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        $city = City::create($this->validated($request));

        return response()->json(['message' => 'Ville ajoutée avec succès.', 'city' => $city], 201);
    }

    public function update(Request $request, string $id)
    {
        $city = City::findOrFail($id);
        $city->update($this->validated($request, $city->id));

        return response()->json(['message' => 'Ville mise à jour avec succès.', 'city' => $city]);
    }

    public function destroy(string $id)
    {
        $city = City::withCount('announcements')->findOrFail($id);

        if ($city->announcements_count > 0) {
            return response()->json(['message' => 'Impossible de supprimer une ville qui contient des annonces.'], 422);
        }

        $city->delete();

        return response()->json(['message' => 'Ville supprimée avec succès.']);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('city', 'name')->ignore($ignoreId)],
            'zip_code' => 'required|integer|min:0',
        ]);
    }
}
