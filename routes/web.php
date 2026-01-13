<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ServicePageController;
use App\Http\Controllers\Public\ProductPageController;
use App\Http\Controllers\Public\GalleryPageController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Public\BookingController;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');

// DB pages
Route::get('/services', [ServicePageController::class, 'index'])->name('services');
Route::get('/products', [ProductPageController::class, 'index'])->name('products');
Route::get('/gallery', [GalleryPageController::class, 'index'])->name('gallery');

// Static pages (still from PageController)
Route::get('/contact', [\App\Http\Controllers\Public\ContactPageController::class, 'index'])->name('contact');


Route::get('/book', [PageController::class, 'book'])->name('book');
Route::get('/book', [BookingController::class, 'create'])->name('book');
Route::post('/book', [BookingController::class, 'store'])->name('book.store');
Route::get('/book/success/{booking}', [BookingController::class, 'success'])->name('book.success');





/*
|--------------------------------------------------------------------------
| Auth redirect target (required for middleware('auth'))
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| Admin Auth (NOT protected)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');



/*
|--------------------------------------------------------------------------
| Admin Area (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class)
        ->names('admin.services');

    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)
        ->names('admin.products');

    Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class)
        ->names('admin.gallery');
    Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])
        ->name('admin.bookings.index');

    Route::get('/bookings/{booking}', [\App\Http\Controllers\Admin\BookingController::class, 'show'])
        ->name('admin.bookings.show');

    Route::patch('/bookings/{booking}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])
        ->name('admin.bookings.status');

    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'edit'])
        ->name('admin.settings.edit');

    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])
        ->name('admin.settings.update');
});
