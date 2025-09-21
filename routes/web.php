<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentification
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Mot de passe oublié
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Déconnexion
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Panier
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Routes protégées par l'auth (si besoin d'autres fonctionnalités)
Route::middleware(['auth'])->group(function () {
    // D'autres routes ici plus tard
});
use Illuminate\Support\Facades\Auth;

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
Route::get('/forgot-password', function () {
   
    return view('auth.forgot-password');
})->name('forgot-password');
// routes/web.php

use App\Http\Controllers\SalonController;

Route::get('/salon', [SalonController::class, 'index'])->name('salon');

Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
Route::get('/services/{category}', [ServiceController::class, 'category'])->name('services.category');
Route::get('/salon', [SalonController::class, 'index']);


use App\Http\Controllers\ChambreController;

// Route pour la page chambre
Route::get('/chambre', [ChambreController::class, 'index'])->name('chambre');
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::resource('products', ProductController::class);
use App\Http\Controllers\CuisineController;

// Routes pour les meubles de cuisine
Route::prefix('cuisine')->group(function () {
    Route::get('/', [CuisineController::class, 'index'])->name('cuisine.index');
    Route::get('/{slug}', [CuisineController::class, 'show'])->name('cuisine.show');
});


use App\Http\Controllers\BureauController;

Route::get('/bureau', [BureauController::class, 'index'])->name('bureau');


use App\Http\Controllers\DecorationController;

Route::get('/decoration', [DecorationController::class, 'index'])->name('decoration');
Route::get('/salon', function () {
    return view('salon'); // Assurez-vous d'avoir une vue salon.blade.php
})->name('salon.home');
Route::get('/cuisine', function () {
    return view('cuisine'); // Assurez-vous d'avoir une vue cuisine.blade.php
})->name('cuisine');

Route::middleware(['web'])->group(function () {
    // Afficher le panier
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    
    // Mettre à jour la quantité
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    
    // Supprimer un produit
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    
    // Passer la commande
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout')->middleware('auth');
});
// Panier
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
    Route::post('/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/apply-discount', [CartController::class, 'applyDiscount'])->name('cart.apply-discount');
});
Route::get('/', [ProductController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');  // Remplace 'home' par la vue que tu veux afficher
})->name('home');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// routes/web.php
Route::get('/cart', [CartController::class, 'index'])->name('cart');
// routes/web.php
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/salon', [SalonController::class, 'index']);
Route::get('/salon', [SalonController::class, 'index'])->name('salon');
use App\Http\Controllers\ProfileController;

// Définition de la route 'profile.show'
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

