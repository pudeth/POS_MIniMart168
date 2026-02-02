<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VoiceController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;

// POS Routes (Public)
Route::get('/', [POSController::class, 'index'])->name('pos.index');
Route::get('/test', function() {
    return response()->json([
        'status' => 'working',
        'users_count' => \App\Models\User::count(),
        'products_count' => \App\Models\Product::count(),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version()
    ]);
})->name('test');
Route::post('/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
Route::get('/customers/search', [POSController::class, 'searchCustomer'])->name('customers.search');
Route::post('/customers', [POSController::class, 'storeCustomer'])->name('customers.store');

// Voice AI Routes
Route::post('/voice/synthesize-khmer', [VoiceController::class, 'synthesizeKhmer'])->name('voice.synthesize');
Route::post('/voice/generate-audio', [VoiceController::class, 'generateKhmerAudio'])->name('voice.audio');
Route::post('/voice/telegram', [VoiceController::class, 'sendVoiceTelegram'])->name('voice.telegram');
Route::post('/voice/telegram-mp3', [VoiceController::class, 'sendReceiptWithVoiceMP3'])->name('voice.telegram.mp3');
Route::get('/voice-test', function() {
    return view('voice-test-fixed');
})->name('voice.test');
Route::get('/telegram-test', [VoiceController::class, 'testTelegram'])->name('telegram.test');
Route::get('/telegram-test-page', function() {
    return view('telegram-test');
})->name('telegram.test.page');
Route::get('/khmer-voice-guide', function() {
    return view('khmer-voice-guide');
})->name('khmer.voice.guide');
Route::post('/suno-bot-test', [VoiceController::class, 'testSunoBot'])->name('suno.bot.test');
Route::get('/suno-bot-page', function() {
    return view('suno-bot-test');
})->name('suno.bot.page');
Route::get('/khmer-voice-installer', function() {
    return view('khmer-voice-installer');
})->name('khmer.voice.installer');

// Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Routes (Protected)
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('customers', AdminCustomerController::class);
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders.index');
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings']);
});
