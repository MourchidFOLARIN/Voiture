<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Espace Public / Pages Statiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/a-propos', [HomeController::class, 'about'])->name('about');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/cgv', [HomeController::class, 'cgv'])->name('cgv');
Route::get('/politique-de-confidentialite', [HomeController::class, 'privacy'])->name('privacy');

// Catalogue & Fiches Produits
Route::get('/catalogue', [CarController::class, 'index'])->name('catalogue.index');
Route::get('/vehicules/{slug}', [CarController::class, 'show'])->name('catalogue.show');
Route::post('/vehicules/{id}/avis', [CarController::class, 'storeReview'])->name('catalogue.review.store')->middleware('auth');

// Comparateur de Véhicules
Route::get('/comparateur', [CompareController::class, 'index'])->name('compare.index');
Route::get('/comparateur/ajouter/{id}', [CompareController::class, 'add'])->name('compare.add');
Route::get('/comparateur/retirer/{id}', [CompareController::class, 'remove'])->name('compare.remove');

// Panier & Achat
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::get('/panier/ajouter/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/panier/retirer', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/panier/options', [CartController::class, 'updateOptions'])->name('cart.options');
Route::get('/commande', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/commande', [CartController::class, 'placeOrder'])->name('cart.order');
Route::get('/commande/succes/{id}', [CartController::class, 'success'])->name('cart.success')->middleware('auth');

// Blog Auto
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Contacts & Essais
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Espace Client (Dashboard Authentifié)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/message', [DashboardController::class, 'sendMessage'])->name('dashboard.message');
    
    // Profile Management (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Espace Concessionnaire (Administration Restreinte)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Véhicules CRUD
    Route::get('/vehicules', [AdminController::class, 'carsIndex'])->name('cars.index');
    Route::get('/vehicules/creer', [AdminController::class, 'carsCreate'])->name('cars.create');
    Route::post('/vehicules', [AdminController::class, 'carsStore'])->name('cars.store');
    Route::get('/vehicules/{id}/modifier', [AdminController::class, 'carsEdit'])->name('cars.edit');
    Route::put('/vehicules/{id}', [AdminController::class, 'carsUpdate'])->name('cars.update');
    Route::delete('/vehicules/{id}', [AdminController::class, 'carsDestroy'])->name('cars.destroy');
    
    // Commandes
    Route::get('/commandes', [AdminController::class, 'ordersIndex'])->name('orders.index');
    Route::get('/commandes/{id}', [AdminController::class, 'ordersShow'])->name('orders.show');
    Route::post('/commandes/{id}/statut', [AdminController::class, 'ordersUpdateStatus'])->name('orders.status');
    
    // Avis
    Route::get('/avis', [AdminController::class, 'reviewsIndex'])->name('reviews.index');
    Route::post('/avis/{id}/approuver', [AdminController::class, 'reviewsApprove'])->name('reviews.approve');
    Route::delete('/avis/{id}', [AdminController::class, 'reviewsDestroy'])->name('reviews.destroy');
    
    // Contacts & Demandes d'Essais
    Route::get('/contacts', [AdminController::class, 'contactsIndex'])->name('contacts.index');
    Route::post('/contacts/{id}/traiter', [AdminController::class, 'contactsUpdateStatus'])->name('contacts.status');
    
    // Messagerie Client-Support (Chat Admin)
    Route::get('/messages', [AdminController::class, 'messagesInbox'])->name('messages.index');
    Route::get('/messages/chat/{clientId}', [AdminController::class, 'messagesChat'])->name('messages.chat');
    Route::post('/messages/chat/{clientId}/repondre', [AdminController::class, 'messagesReply'])->name('messages.reply');
    
    // Utilisateurs
    Route::get('/utilisateurs', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::post('/utilisateurs/{id}/role', [AdminController::class, 'usersToggleRole'])->name('users.role');
    
    // Data Exports (CSV & PDF-printable HTML)
    Route::get('/export/ventes', [AdminController::class, 'exportSalesCsv'])->name('export.sales');
    Route::get('/export/rapport-mensuel', [AdminController::class, 'downloadSalesReportPdf'])->name('export.pdf');
});

require __DIR__.'/auth.php';
