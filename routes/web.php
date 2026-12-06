<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FieldController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\FieldController as AdminFieldController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MyBookingController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminBookingController;

// =====================================
// 1. HALAMAN UTAMA
// =====================================

Route::get('/', [FieldController::class, 'index'])
    ->name('fields.index');


// =====================================
// 2. ROUTE PELANGGAN
// =====================================

Route::middleware(['auth'])->group(function () {

    Route::get('/booking/{id}', [BookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    // Pembayaran
    Route::get('/booking/{booking}/bayar',
        [PaymentController::class, 'create']
    )->name('payments.create');

    Route::post('/booking/{booking}/bayar',
        [PaymentController::class, 'store']
    )->name('payments.store');

    // Riwayat booking
    Route::get('/riwayat-booking',
        [MyBookingController::class, 'index']
    )->name('booking.history');

});


// =====================================
// 3. ROUTE KHUSUS ADMIN
// =====================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        // CRUD lapangan
        Route::resource('fields', AdminFieldController::class);

        // Daftar pembayaran
        Route::get('/payments',
            [AdminPaymentController::class, 'index']
        )->name('payments.index');

        // Bukti pembayaran
        Route::get('/payments/{payment}/bukti',
            [AdminPaymentController::class, 'proof']
        )->name('payments.proof');

        // Konfirmasi pembayaran
        Route::patch('/payments/{payment}/status',
            [AdminPaymentController::class, 'updateStatus']
        )->name('payments.update');

        // Kelola booking
        Route::get('/bookings',
            [AdminBookingController::class, 'index']
        )->name('bookings.index');

        Route::patch('/bookings/{booking}/status',
            [AdminBookingController::class, 'updateStatus']
        )->name('bookings.updateStatus');

});


// =====================================
// 4. LOGIN DAN REGISTRASI
// =====================================

require __DIR__.'/auth.php';
