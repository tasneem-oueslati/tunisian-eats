<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\IsAdmin;

// ---------- Public ----------
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/catalogue', [ProductController::class, 'index'])->name('catalogue');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Le panier est stocké en session : on peut le remplir sans être connecté.
// La connexion n'est demandée qu'au moment de valider la commande.
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// ---------- Clients connectés ----------
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () { return redirect()->route('catalogue'); })->name('dashboard');
    Route::post('/product/{id}/comment', [ProductController::class, 'addComment'])->name('product.comment');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/mes-commandes', [OrderController::class, 'index'])->name('orders.index');
});

// ---------- Administration (is_admin = 1 obligatoire) ----------
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/products', [AdminController::class, 'index'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroy'])->name('admin.products.destroy');

    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::patch('/orders/{order}', [AdminController::class, 'updateOrder'])->name('admin.orders.update');
});

require __DIR__.'/auth.php';
