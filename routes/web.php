<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TenantController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Parameter {tenant} hanya cocok dengan akun Penghuni, {staff} hanya dengan Pengelola.
Route::bind('tenant', fn ($value) => User::where('role', 'penghuni')->findOrFail($value));
Route::bind('staff', fn ($value) => User::where('role', 'pengelola')->findOrFail($value));

Route::redirect('/', '/dashboard');

/* ---------- Tamu ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});

/* ---------- Pengguna login (semua peran) ---------- */
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::put('/akun/password', [AccountController::class, 'password'])->name('account.password');

    // Bukti transfer: otorisasi lewat PaymentPolicy (staf atau pemilik pembayaran)
    Route::get('/pembayaran/{payment}/bukti', [PaymentController::class, 'proof'])->name('payments.proof');
    Route::get('/tagihan/{invoice}', [InvoiceController::class, 'show'])
        ->middleware('role:admin,pengelola')->name('invoices.show');

    /* ---------- Admin saja ---------- */
    Route::middleware('role:admin')->group(function () {
        Route::resource('properties', PropertyController::class)->except(['index', 'show']);
        Route::resource('rooms', RoomController::class)->except(['index', 'show']);
        Route::resource('staff', StaffController::class)->except(['show']);
    });

    /* ---------- Admin & Pengelola ---------- */
    Route::middleware('role:admin,pengelola')->group(function () {
        Route::get('properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');

        Route::resource('amenities', AmenityController::class)->except(['show', 'create']);
        Route::resource('tenants', TenantController::class);
        Route::resource('leases', LeaseController::class)->except(['show', 'destroy']);

        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::post('invoices/generate', [InvoiceController::class, 'generate'])->name('invoices.generate');
        Route::delete('invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');

        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::post('payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
    });

    /* ---------- Penghuni saja ---------- */
    Route::middleware('role:penghuni')->prefix('penghuni')->name('tenant.')->group(function () {
        Route::get('kamar', [PortalController::class, 'room'])->name('room');
        Route::get('tagihan', [PortalController::class, 'invoices'])->name('invoices');
        Route::get('tagihan/{invoice}', [PortalController::class, 'invoice'])->name('invoices.show');
        Route::get('pembayaran', [PortalController::class, 'pay'])->name('pay');
        Route::post('tagihan/{invoice}/bayar', [PortalController::class, 'storePayment'])->name('pay.store');
        Route::get('riwayat', [PortalController::class, 'history'])->name('history');
    });
});
