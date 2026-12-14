<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Boutique publique
Route::get('/', HomeController::class)->name('home');
Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog');
Route::get('/categorie/{category}', [CatalogController::class, 'index'])->name('catalog.category');
Route::get('/livre/{product}', [CatalogController::class, 'show'])->name('product.show');
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/a-propos', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/conditions-de-vente', [PageController::class, 'terms'])->name('pages.terms');

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);
    Route::get('/mot-de-passe-oublie', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reinitialiser/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reinitialiser', [AuthController::class, 'reset'])->name('password.update');
});

// Espace client
Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
    Route::get('/commande', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/commande', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/mon-compte/commandes', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/mon-compte/commandes/{order}', [AccountController::class, 'showOrder'])->name('account.orders.show');
    Route::post('/mon-compte/commandes/{order}/annuler', [AccountController::class, 'cancelOrder'])->name('account.orders.cancel');
    Route::get('/mon-compte/profil', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/mon-compte/profil', [AccountController::class, 'updateProfile'])->name('account.profile.update');
});

// Administration de la boutique
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('produits', Admin\ProductController::class)->parameters(['produits' => 'product'])->names('products')->except('show');
    Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/commandes', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/commandes/{order}/statut', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/clients', [Admin\CustomerController::class, 'index'])->name('customers.index');
});
