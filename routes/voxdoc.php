<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Support\Plans;
use Illuminate\Support\Facades\Route;

// À inclure à la fin de routes/web.php :   require __DIR__ . '/voxdoc.php';

Route::view('/conditions', 'voxdoc.terms')->name('terms');
Route::view('/confidentialite', 'voxdoc.privacy')->name('privacy');
Route::get('/conseils', fn () => view('voxdoc.tips.index', ['articles' => \App\Support\Articles::all()]))->name('tips.index');
Route::get('/conseils/{slug}', function (string $slug) {
    $a = \App\Support\Articles::find($slug);
    abort_unless($a, 404);
    return view('voxdoc.tips.show', ['a' => $a, 'slug' => $slug]);
})->name('tips.show');
Route::get('/tarifs', fn () => view('voxdoc.pricing', ['plans' => Plans::all()]))->name('pricing');

Route::middleware(['auth'])->group(function () {
    Route::get('/commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/nouvelle', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/commandes', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
    Route::get('/commandes/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/commandes/{order}/etat', [OrderController::class, 'status'])->name('orders.status');
    Route::get('/commandes/{order}/voix', [OrderController::class, 'stream'])->name('orders.stream');
    Route::get('/commandes/{order}/fichier/{type}', [OrderController::class, 'file'])
        ->where('type', 'transcript|summary|voice')->name('orders.file');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/abonnement/{plan}', [PaymentController::class, 'start'])->where('plan', 'etudiant|complet')->name('payments.start');
    Route::get('/paiement/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/paiement/{payment}/preuve', [PaymentController::class, 'proof'])->middleware('throttle:10,1')->name('payments.proof');
});

Route::middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/utilisateurs', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/utilisateurs/{user}/formule', [AdminController::class, 'grant'])->name('admin.grant');
    Route::post('/paiements/{payment}/confirmer', [AdminController::class, 'confirmPayment'])->name('admin.pay.confirm');
    Route::post('/paiements/{payment}/rejeter', [AdminController::class, 'rejectPayment'])->name('admin.pay.reject');
});

Route::get('/sitemap.xml', function () {
    $urls = [route('home'), route('pricing'), route('tips.index'), route('terms'), route('privacy')];
    foreach (array_keys(\App\Support\Articles::all()) as $slug) {
        $urls[] = route('tips.show', $slug);
    }
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $u) {
        $xml .= '<url><loc>' . e($u) . '</loc></url>';
    }
    return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');
