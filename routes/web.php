<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

// Boutique publique
Route::get('/', HomeController::class)->name('home');
Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog');
Route::get('/categorie/{category}', [CatalogController::class, 'index'])->name('catalog.category');
Route::get('/media/produits/{product}', [\App\Http\Controllers\MediaController::class, 'product'])->name('media.product');
Route::get('/media/realisations/{project}', [\App\Http\Controllers\MediaController::class, 'project'])->name('media.project');
Route::get('/produit/{product}', [CatalogController::class, 'show'])->name('product.show');
Route::get('/quel-climatiseur', \App\Http\Controllers\AcAdvisorController::class)->name('ac.advisor');
Route::get('/realisations', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/realisations/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/devis', [QuoteController::class, 'create'])->name('quotes.create');
Route::post('/devis', [QuoteController::class, 'store'])->middleware('throttle:5,1')->name('quotes.store');
Route::get('/devis/merci', [QuoteController::class, 'thanks'])->name('quotes.thanks');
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
    Route::resource('produits', Admin\ProductController::class)->parameters(['produits' => 'product'])->names('products');
    Route::resource('categories', Admin\CategoryController::class)->except('create');
    Route::get('/commandes', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/commandes/{order}/modifier', [Admin\OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/commandes/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::delete('/commandes/{order}', [Admin\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::patch('/commandes/{order}/statut', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/clients', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/clients/{user}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::get('/clients/{user}/modifier', [Admin\CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/clients/{user}', [Admin\CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/clients/{user}', [Admin\CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::patch('/clients/{user}/grossiste', [Admin\CustomerController::class, 'wholesale'])->name('customers.wholesale');
    Route::resource('realisations', Admin\ProjectController::class)->parameters(['realisations' => 'project'])->names('projects');
    Route::get('/devis', [Admin\QuoteController::class, 'index'])->name('quotes.index');
    Route::get('/devis/{quote}', [Admin\QuoteController::class, 'show'])->name('quotes.show');
    Route::get('/devis/{quote}/modifier', [Admin\QuoteController::class, 'edit'])->name('quotes.edit');
    Route::put('/devis/{quote}', [Admin\QuoteController::class, 'update'])->name('quotes.update');
    Route::delete('/devis/{quote}', [Admin\QuoteController::class, 'destroy'])->name('quotes.destroy');
    Route::patch('/devis/{quote}/statut', [Admin\QuoteController::class, 'updateStatus'])->name('quotes.status');

    // Gestion de stock (même stock que le site)
    Route::get('/stock', [Admin\StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/mouvements', [Admin\StockController::class, 'movements'])->name('stock.movements');
    Route::get('/stock/entree', [Admin\StockController::class, 'entry'])->name('stock.entry');
    Route::post('/stock/entree', [Admin\StockController::class, 'storeEntry'])->name('stock.entry.store');
    Route::get('/stock/sortie', [Admin\StockController::class, 'exit'])->name('stock.exit');
    Route::post('/stock/sortie', [Admin\StockController::class, 'storeExit'])->name('stock.exit.store');
    Route::get('/stock/inventaire', [Admin\StockController::class, 'inventory'])->name('stock.inventory');
    Route::post('/stock/inventaire', [Admin\StockController::class, 'storeInventory'])->name('stock.inventory.store');
    Route::resource('fournisseurs', Admin\SupplierController::class)->parameters(['fournisseurs' => 'supplier'])->names('suppliers');
    Route::get('/comptoir', [Admin\SaleController::class, 'index'])->name('sales.index');
    Route::get('/comptoir/nouvelle-vente', [Admin\SaleController::class, 'create'])->name('sales.create');
    Route::post('/comptoir', [Admin\SaleController::class, 'store'])->name('sales.store');
    Route::get('/comptoir/{sale}', [Admin\SaleController::class, 'show'])->name('sales.show');
    Route::get('/comptoir/{sale}/ticket', [Admin\SaleController::class, 'receipt'])->name('sales.receipt');
    Route::post('/comptoir/{sale}/annuler', [Admin\SaleController::class, 'cancel'])->name('sales.cancel');
});
