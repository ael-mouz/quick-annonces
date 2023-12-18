<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('announcement') : view('pages.home.index');
})->name('home');

// Authentication
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public listings
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcement');
Route::get('/announcements/filter', [AnnouncementController::class, 'filter_announcement'])->name('filter_announcement');
Route::get('/announcements/search', [AnnouncementController::class, 'search_announcement'])->name('search_announcement');
Route::get('/announcements/immobilier', [AnnouncementController::class, 'index'])->defaults('group', 'immobilier')->name('immobilier_announcements');
Route::get('/announcements/multimedia', [AnnouncementController::class, 'index'])->defaults('group', 'multimedia')->name('multimedia_announcements');
Route::get('/announcements/maison', [AnnouncementController::class, 'index'])->defaults('group', 'maison')->name('maison_announcements');
Route::get('/announcements/vehicules', [AnnouncementController::class, 'index'])->defaults('group', 'vehicules')->name('vehicules_announcements');
Route::get('/announcements/emploi', [AnnouncementController::class, 'index'])->defaults('group', 'emploi')->name('emploi_announcements');
Route::get('/announcements/objects', [AnnouncementController::class, 'index'])->defaults('group', 'objects')->name('objects_announcements');

// Members
Route::middleware(['auth'])->group(function () {
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('create_announcement');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('store_announcement');
    Route::get('/announcements/myannouncement', [AnnouncementController::class, 'my_announcement'])->name('my_announcement');
    Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->whereNumber('id')->name('edit_announcements');
    Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->whereNumber('id')->name('update_announcement');
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->whereNumber('id')->name('delete_announcements');
});

// Administration
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('show_users');
    Route::delete('/users/{id}', [UserController::class, 'delete'])->name('users.destroy');

    Route::get('/announcements/delete', [AnnouncementController::class, 'destroyPage'])->name('delete_announcements_page');
    Route::get('/announcement/validate', [AnnouncementController::class, 'validateAnnouncementPage'])->name('validate_announcement_page');
    Route::put('/announcement/{id}/validate', [AnnouncementController::class, 'validateAnnouncement'])->name('validate_announcement');

    Route::get('/city', [CityController::class, 'index'])->name('show_city');
    Route::get('/city/create', [CityController::class, 'create'])->name('create_city');
    Route::post('/city', [CityController::class, 'store'])->name('store_city');
    Route::get('/city/{id}/edit', [CityController::class, 'edit'])->name('edit_city');
    Route::put('/city/{id}', [CityController::class, 'update'])->name('update_city');
    Route::delete('/city/{id}', [CityController::class, 'destroy'])->name('delete_city');

    Route::get('/category', [CategoryController::class, 'index'])->name('show_category');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('create_category');
    Route::post('/category', [CategoryController::class, 'store'])->name('store_category');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('edit_category');
    Route::put('/category/{id}', [CategoryController::class, 'update'])->name('update_category');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('delete_category');
});

// Must stay last so it doesn't shadow the fixed /announcements/... paths above.
Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])->whereNumber('id')->name('show_announcement');
