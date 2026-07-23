<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Actions\HomeAction;
use App\Actions\ListFlowersAction;
use App\Actions\GetFlowerDetailsAction;
use App\Actions\Cart\AddToCartAction;
use App\Actions\Cart\UpdateCartAction;
use App\Actions\Cart\RemoveFromCartAction;
use App\Actions\ShowCheckoutAction;
use App\Actions\PlaceOrderAction;

use App\Http\Controllers\ContentController;

Route::get('/about', [ContentController::class, 'about'])->name('about');
Route::get('/contacts', [ContentController::class, 'contacts'])->name('contacts');
Route::get('/delivery', [ContentController::class, 'delivery'])->name('delivery');
Route::get('/terms', [ContentController::class, 'terms'])->name('terms');

Route::get('/', HomeAction::class)->name('home');

Route::get('/catalog', ListFlowersAction::class)->name('catalog.index');
Route::get('/catalog/{slug}', GetFlowerDetailsAction::class)->name('catalog.show');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::post('/add/{flower}', AddToCartAction::class)->name('add');
    Route::patch('/update/{flowerId}/{quantity}', UpdateCartAction::class)->name('update');
    Route::delete('/remove/{flowerId}', RemoveFromCartAction::class)->name('remove');
    Route::get('/checkout', ShowCheckoutAction::class)->name('checkout');
    Route::post('/checkout', PlaceOrderAction::class)->name('place');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
