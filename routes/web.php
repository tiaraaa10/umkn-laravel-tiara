<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [UserController::class, 'dashboard'])->name('home');

Route::get('/games', [ProductController::class, 'games'])->name('halaman.game');
Route::get('/products', [ProductController::class, 'products'])->name('halaman.produk');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.detail');

/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/

Route::controller(CartController::class)->group(function () {

    Route::get('/keranjang', 'index')->name('cart.index');
    Route::post('/keranjang/{id}', 'add')->name('cart.add');
    Route::delete('/keranjang/{id}', 'remove')->name('cart.remove');
    Route::get('/checkout', 'checkout')->name('cart.checkout');

});

/*
|--------------------------------------------------------------------------
| LOGIN USER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD USER
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [UserController::class, 'dashboard'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::controller(ProfileController::class)->group(function () {

        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');

    });

    Route::get('/my-profile', [UserController::class, 'profile'])
        ->name('user.profile');

    /*
    |--------------------------------------------------------------------------
    | PAYMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/payment', [CartController::class, 'paymentPage'])
        ->name('payment.index');

    Route::post('/payment/process', [CartController::class, 'processPayment'])
        ->name('payment.confirm');

    Route::get('/riwayat/detail/{id}', [CartController::class, 'detailRiwayat'])
        ->name('user.riwayat.detail');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // PRODUK
        Route::get('/produk', [AdminController::class, 'produk'])
            ->name('product.index');

        Route::get('/produk/create', [AdminController::class, 'create'])
            ->name('product.create');

        Route::post('/produk/store', [AdminController::class, 'store'])
            ->name('product.store');

        Route::get('/produk/edit/{id}', [AdminController::class, 'edit'])
            ->name('product.edit');

        Route::put('/produk/update/{id}', [AdminController::class, 'update'])
            ->name('product.update');

        Route::delete('/produk/delete/{id}', [AdminController::class, 'destroy'])
            ->name('product.delete');

        /*
        |--------------------------
        | KATEGORI (FIX FULL)
        |--------------------------
        */

        Route::get('/kategori', [AdminController::class, 'kategori'])
            ->name('kategori');

        Route::get('/kategori/create', [AdminController::class, 'createKategori'])
            ->name('kategori.create');

        Route::post('/kategori/store', [AdminController::class, 'storeKategori'])
            ->name('kategori.store');
// EDIT KATEGORI
Route::get('/kategori/edit/{id}', [AdminController::class, 'editKategori'])
    ->name('kategori.edit');

// UPDATE KATEGORI
Route::put('/kategori/update/{id}', [AdminController::class, 'updateKategori'])
    ->name('kategori.update');

// DELETE KATEGORI
Route::delete('/kategori/delete/{id}', [AdminController::class, 'deleteKategori'])
    ->name('kategori.delete');            

        // ORDERS
        Route::get('/orders', [AdminController::class, 'orders'])
            ->name('orders');

        // PELANGGAN
        Route::get('/pelanggan', [AdminController::class, 'pelanggan'])
            ->name('pelanggan');

        // INVOICE
        Route::get('/invoice/{id}', [AdminController::class, 'invoice'])
            ->name('invoice');

        // RESET PASSWORD
        Route::put('/pelanggan/reset-password/{id}', [AdminController::class, 'resetPassword'])
            ->name('pelanggan.reset');
    });


});

require __DIR__.'/auth.php';