<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// Каталог іграшок (Критерій 2: Пошук та фільтрація за віком)
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// CRUD для іграшок
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

// Оформлення замовлення (Критерій 12: Процедура + Критерій 11: Транзакція + Критерій 9: Тригер на знижку)
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// Адмін-панель: Сезонна акція (Критерій 10: Курсор)
Route::get('/admin/seasonal', [AdminController::class, 'seasonalForm'])->name('admin.seasonal');
Route::post('/admin/seasonal', [AdminController::class, 'applyDiscount']);
