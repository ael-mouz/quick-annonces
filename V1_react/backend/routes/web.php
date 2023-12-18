<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| This service only exposes the JSON API used by the React frontend.
*/

Route::get('/', fn () => response()->json([
    'name' => 'Quick Annonces API',
    'frontend' => config('app.frontend_url'),
]));
