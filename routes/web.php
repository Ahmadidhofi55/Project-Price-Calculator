<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ServiceCategoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class);
    Route::resource('categories', ServiceCategoryController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('payment-methods', PaymentController::class);
    Route::resource('transactions', TransactionController::class)->only(['index', 'show','update']);
    Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);

    Route::get('/projects/items/{item}/edit', [ProjectController::class, 'editItem'])
        ->name('projects.items.edit');
    Route::post('/projects/{project}/items', [ProjectController::class, 'storeItem'])->name('projects.items.store');
    Route::delete('/projects/items/{item}', [ProjectController::class, 'destroyItem'])->name('projects.items.destroy');
    Route::put('/projects/{project}/update-payment', [ProjectController::class, 'updatePayment'])
    ->name('projects.updatePayment');
    Route::get('/projects/{project}/invoice', [ProjectController::class, 'printInvoice'])
    ->name('projects.invoice');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/{id}/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

   Route::post('/projects/{project}/transactions', [TransactionController::class, 'store'])
    ->name('projects.transactions.store');
});
