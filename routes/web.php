<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PlaceInteractionController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/mapa', function () {
    $parchesBase = json_decode((string) file_get_contents(public_path('data/parches-base.json')), true) ?: [];

    return view('mapa', ['parchesBase' => $parchesBase]);
})->name('mapa');

Route::post('/chat', ChatController::class)
    ->middleware('throttle:20,1')
    ->name('chat');

Route::get('/places/interactions', [PlaceInteractionController::class, 'show'])
    ->name('places.interactions.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::get('/places/catalog', [AdminPlaceController::class, 'catalog'])->name('places.catalog');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/places/favorites', [PlaceInteractionController::class, 'favorites'])->name('places.favorites.index');
    Route::post('/places/favorites/toggle', [PlaceInteractionController::class, 'toggleFavorite'])->name('places.favorites.toggle');
    Route::post('/places/reviews', [PlaceInteractionController::class, 'storeReview'])->name('places.reviews.store');
    Route::delete('/places/reviews/{review}', [PlaceInteractionController::class, 'destroyReview'])->name('places.reviews.destroy');

    Route::middleware(EnsureUserIsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/places', [AdminPlaceController::class, 'store'])->name('places.store');
        Route::delete('/places/{place}', [AdminPlaceController::class, 'destroy'])->name('places.destroy');
        Route::post('/places/block', [AdminPlaceController::class, 'blockBase'])->name('places.block');
        Route::post('/places/unblock', [AdminPlaceController::class, 'unblockBase'])->name('places.unblock');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'toggleRole'])->name('users.role');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
