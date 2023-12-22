<?php

namespace App\Http\Controllers;

use App\Http\Requests\CityRequest;
use App\Models\City;

/**
 * @tags Villes
 */
class CityController extends Controller
{
    /**
     * List cities
     *
     * Every city with its number of ads, sorted by name.
     *
     * @unauthenticated
     */
    public function index()
    {
        return response()->json(['cities' => City::withCount('announcements')->orderBy('name')->get()]);
    }

    /**
     * Show a city (admin)
     */
    public function show(string $id)
    {
        return response()->json(['city' => City::findOrFail($id)]);
    }

    /**
     * Add a city (admin)
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return response()->json(['message' => 'Ville ajoutée avec succès.', 'city' => $city], 201);
    }

    /**
     * Edit a city (admin)
     */
    public function update(CityRequest $request, string $id)
    {
        $city = City::findOrFail($id);
        $city->update($request->validated());

        return response()->json(['message' => 'Ville mise à jour avec succès.', 'city' => $city]);
    }

    /**
     * Delete a city (admin)
     *
     * Refused with 422 while the city still has ads.
     */
    public function destroy(string $id)
    {
        $city = City::withCount('announcements')->findOrFail($id);

        if ($city->announcements_count > 0) {
            return response()->json(['message' => 'Impossible de supprimer une ville qui contient des annonces.'], 422);
        }

        $city->delete();

        return response()->json(['message' => 'Ville supprimée avec succès.']);
    }
}
