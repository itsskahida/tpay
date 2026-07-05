<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentCategoryController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::prefix('payment-categories')->group(function () {
    Route::get('/', [PaymentCategoryController::class, 'index'])->name('payment_categories.index');
    Route::get('/create', [PaymentCategoryController::class, 'create'])->name('payment_categories.create');
    Route::post('/', [PaymentCategoryController::class, 'store'])->name('payment_categories.store');
    Route::get('/{id}/edit', [PaymentCategoryController::class, 'edit'])->name('payment_categories.edit');
    Route::put('/{id}', [PaymentCategoryController::class, 'update'])->name('payment_categories.update');
    Route::delete('/{id}', [PaymentCategoryController::class, 'destroy'])->name('payment_categories.destroy');
});

Route::prefix('transactions')->group(function () {
    Route::get('/', [TransactionController::class, 'index']);
    Route::post('/', [TransactionController::class, 'store']);
    Route::put('/{transaction}', [TransactionController::class, 'update']);
    Route::delete('/{transaction}', [TransactionController::class, 'destroy']);
});

