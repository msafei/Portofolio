<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [\App\Http\Controllers\AboutController::class, 'index'])->name('about');
Route::get('/portofolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portofolio_detail/{key}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/certificates', [\App\Http\Controllers\CertificateController::class, 'index'])->name('certificates.index');

Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

Route::get('/sitemap.xml', \App\Http\Controllers\SitemapController::class)->name('sitemap');

// Admin: akses hanya via /cms/admin (tanpa redirect /admin demi keamanan).

// Original Breeze Profile routes, redirect them to admin
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
