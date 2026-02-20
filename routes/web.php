<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogpostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\FaqManagementController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\PostController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/blog', [BlogpostController::class, 'index']);
Route::get('/blog/{slug}', [HomeController::class, 'show'])->name('blog.show');


Route::middleware('guest')->group(function () {
    Route::get('/kepo', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/kn-login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('services', ServiceController::class);
    Route::resource('portfolios', PortfolioController::class);

    // FAQ
    Route::get('/faqs', [FaqManagementController::class, 'index'])->name('faqs.index');

    // Category Routes
    Route::post('/faqs/category', [FaqManagementController::class, 'storeCategory'])->name('faqs.category.store');
    Route::put('/faqs/category/{category}', [FaqManagementController::class, 'updateCategory'])->name('faqs.category.update');
    Route::delete('/faqs/category/{category}', [FaqManagementController::class, 'destroyCategory'])->name('faqs.category.destroy');

    // FAQ Content Routes
    Route::post('/faqs/content', [FaqManagementController::class, 'storeFaq'])->name('faqs.content.store');
    Route::put('/faqs/content/{faq}', [FaqManagementController::class, 'updateFaq'])->name('faqs.content.update');
    Route::delete('/faqs/content/{faq}', [FaqManagementController::class, 'destroyFaq'])->name('faqs.content.destroy');

    // REVIEWS
    Route::resource('reviews', ReviewController::class);

    // COMPANY DATA
    Route::get('/company', [CompanySettingController::class, 'edit'])->name('company.edit');
    Route::put('/company', [CompanySettingController::class, 'update'])->name('company.update');

    // OUR CLIENTS
    Route::resource('clients', ClientController::class);

    // BLOG POSTS
    Route::resource('posts', PostController::class);
    Route::post('posts/upload-image', [App\Http\Controllers\Admin\PostController::class, 'uploadImage'])->name('posts.upload');

});


require __DIR__ . '/auth.php';
