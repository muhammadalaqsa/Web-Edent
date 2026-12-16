<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Editor;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (guest, client, editor, admin) ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/editors/{editor}', [HomeController::class, 'show'])->name('editors.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Webhook pembayaran (tanpa CSRF & tanpa login)
Route::post('/webhooks/midtrans', [WebhookController::class, 'midtrans']);
Route::post('/webhooks/xendit', [WebhookController::class, 'xendit']);

// ---------- Harus login ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // History & detail pesanan (client, editor, admin)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Chat (client & editor pada pesanan tsb)
    Route::get('/orders/{order}/messages', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/orders/{order}/messages', [ChatController::class, 'store'])->name('chat.store');

    // ---------- Client saja ----------
    Route::middleware('role:client')->group(function () {
        Route::get('/services/{service}/order', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/services/{service}/order', [OrderController::class, 'store'])->name('orders.store');
        Route::post('/orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/orders/{order}/pay', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/orders/{order}/pay', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/pay/fake/{payment}', [PaymentController::class, 'fake'])->name('payments.fake');
        Route::post('/pay/fake/{payment}', [PaymentController::class, 'fakePay'])->name('payments.fake.pay');
        Route::get('/payments/{payment}/finish', [PaymentController::class, 'finish'])->name('payments.finish');
    });

    // ---------- Editor saja ----------
    Route::middleware('role:editor')->prefix('editor')->name('editor.')->group(function () {
        Route::get('/', [Editor\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/katalog', [Editor\CatalogController::class, 'index'])->name('catalog');
        Route::post('/layanan', [Editor\CatalogController::class, 'storeService'])->name('services.store');
        Route::patch('/layanan/{service}', [Editor\CatalogController::class, 'toggleService'])->name('services.toggle');
        Route::delete('/layanan/{service}', [Editor\CatalogController::class, 'destroyService'])->name('services.destroy');
        Route::post('/sample', [Editor\CatalogController::class, 'storeSample'])->name('samples.store');
        Route::delete('/sample/{sample}', [Editor\CatalogController::class, 'destroySample'])->name('samples.destroy');

        Route::post('/orders/{order}/accept', [OrderController::class, 'accept'])->name('orders.accept');
        Route::post('/orders/{order}/deliver', [OrderController::class, 'deliver'])->name('orders.deliver');
        Route::get('/laporan.pdf', [Editor\DashboardController::class, 'pdf'])->name('report.pdf');
    });

    // ---------- Admin saja ----------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/editors/create', [Admin\EditorController::class, 'create'])->name('editors.create');
        Route::post('/editors', [Admin\EditorController::class, 'store'])->name('editors.store');
        Route::get('/laporan.pdf', [Admin\DashboardController::class, 'pdf'])->name('report.pdf');
    });
});
