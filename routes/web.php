<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;  // ← AJOUT IMPORTANT
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes pour les catégories spécifiques
Route::get('/sacs', [HomeController::class, 'sacs'])->name('sacs');
Route::get('/sacs-couffins', [HomeController::class, 'sacsCouffins'])->name('sacs.couffins');
Route::get('/bijoux', [HomeController::class, 'bijoux'])->name('bijoux');
Route::get('/boite-a-bijoux', [HomeController::class, 'boiteABijoux'])->name('boite.a.bijoux');
Route::get('/chaussures', [HomeController::class, 'chaussures'])->name('chaussures');
Route::get('/montres', [HomeController::class, 'montres'])->name('montres');
Route::get('/makeup-tools', [HomeController::class, 'makeupTools'])->name('makeup.tools');
Route::get('/portefeuille', [HomeController::class, 'portefeuille'])->name('portefeuille');
Route::get('/promos', [HomeController::class, 'promos'])->name('promos');

// Routes produits
Route::resource('products', ProductController::class);

// Routes catégories
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

// Routes panier
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');

// Routes Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/buy-now/{product}', [CheckoutController::class, 'buyNow'])->name('checkout.buyNow');
Route::get('/buy-now/checkout', [CheckoutController::class, 'buyNowCheckout'])->name('checkout.buyNow.page');
Route::post('/order/process', [CheckoutController::class, 'processOrder'])->name('order.process');
Route::get('/order/success', [CheckoutController::class, 'orderSuccess'])->name('order.success');

// Routes admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/edit/{id}', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::post('/products/update/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
});

// Routes d'authentification
Auth::routes();

// ROUTE TEMPORAIRE POUR CRÉER L'ADMIN - À SUPPRIMER APRÈS UTILISATION
Route::get('/create-admin-now', function() {
    try {
        // Trouver ou créer l'utilisateur
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin@boutique.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
            ]
        );
        
        // FORCER is_admin à true même si l'utilisateur existait déjà
        $user->is_admin = true;
        $user->save();
        
        return "✅ Admin créé/corrigé avec succès!<br>" .
               "Email: admin@boutique.com<br>" .
               "Mot de passe: admin123<br>" .
               "ID: " . $user->id . "<br>" .
               "is_admin: " . ($user->is_admin ? 'true' : 'false');
    } catch (\Exception $e) {
        return "❌ Erreur: " . $e->getMessage();
    }
});