
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

// Pages publiques
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/sunglasses', [PageController::class, 'sunglasses'])->name('sunglasses');
Route::get('/optical', [PageController::class, 'optical'])->name('optical');
Route::get('/accessories', [PageController::class, 'accessories'])->name('accessories');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Pages produits publiques
Route::get('/categories/{id}', [ProductController::class, 'category'])
    ->name('categories.show');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

// Authentification
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Administration protégée
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Catégories
        Route::resource('categories', CategoryController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Produits
        Route::resource('products', AdminProductController::class)
            ->names('product');

        // Marques
        Route::resource('brands', BrandController::class);

        // Messages clients
        Route::get('/messages', [MessageController::class, 'index'])
            ->name('messages.index');

                // Commandes
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::post('/orders/{id}', [AdminOrderController::class, 'update'])
            ->name('orders.update');

    });

// Compte client
Route::get('/account', [AccountController::class, 'index'])
    ->middleware('auth')
    ->name('account');

// Recherche
Route::get('/search', [ProductController::class, 'search'])
    ->name('products.search');

// Panier et commandes clients
Route::middleware('auth')->group(function () {

    // Shopping Bag
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [OrderController::class, 'create'])->name('orders.create');

    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
});
