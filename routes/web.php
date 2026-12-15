<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\TeknisiDashboardController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Dashboard Multi-Role
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard Pengguna
    Route::get('/dashboard', function () {
        if (Auth::user()->role !== 'pengguna') {
            abort(403, 'Anda tidak memiliki akses.');
        }
        return app(UserDashboardController::class)->index();
    })->middleware(['verified'])->name('pengguna.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Route Spesifik Teknisi (WAJIB di atas /teknisi/{id})
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard-teknisi', [TeknisiDashboardController::class, 'dashboard'])->name('teknisi.dashboard');
    Route::get('/teknisi/data-diri', [TeknisiController::class, 'editDataDiri'])->name('teknisi.dataDiri');
    Route::put('/teknisi/data-diri', [TeknisiController::class, 'updateDataDiri'])->name('teknisi.updateDataDiri');
    Route::get('/teknisi/riwayat', [TeknisiController::class, 'riwayat'])->name('teknisi.riwayat');
    Route::get('/teknisi/order/{id}', [TeknisiController::class, 'show'])->whereNumber('id')->name('teknisi.order.show');
    Route::get('/teknisi/tanggal/{id}', [TeknisiDashboardController::class, 'show'])->whereNumber('id')->name('teknisi.order.showDetailTanggal');
    Route::put('/teknisi/order/{id}', [TeknisiController::class, 'updateOrder'])->whereNumber('id')->name('teknisi.updateOrder');

    // Baru route detail profil teknisi dengan parameter numerik
    Route::get('/teknisi/{id}', [TeknisiController::class, 'detail'])
        ->whereNumber('id')
        ->name('user.teknisiDetail');

    // Pencarian & Order Pengguna
    Route::get('/search', [TeknisiController::class, 'search'])->name('user.searchTeknisi');
    Route::post('/order/{teknisiId}', [OrderController::class, 'store'])->whereNumber('teknisiId')->name('user.orderTeknisi');
    Route::get('/orders', [OrderController::class, 'index'])->name('user.orders');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id')->name('user.orderDetail');
    Route::post('/orders/{id}/rating', [OrderController::class, 'storeRating'])->whereNumber('id')->name('user.orderRating');

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Dashboard & Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard-admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('/create-teknisi', function () {
            if (Auth::user()->role !== 'admin') {
                abort(403, 'Anda tidak memiliki akses.');
            }
            return app(AdminController::class)->createForm();
        })->name('admin.createTeknisi');

        Route::post('/create-teknisi', function (Request $request) {
            if (Auth::user()->role !== 'admin') {
                abort(403, 'Anda tidak memiliki akses.');
            }
            return app(AdminController::class)->create($request);
        })->name('admin.storeTeknisi');
    });

    /*
    |--------------------------------------------------------------------------
    | Payment Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('payments')->group(function () {
        Route::get('order/{order}/payment', [PaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('order/{order}/payment', [PaymentController::class, 'store'])
            ->name('payments.store');

        Route::get('payment/{payment}', [PaymentController::class, 'show'])
            ->name('payments.show');
    });
});

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';