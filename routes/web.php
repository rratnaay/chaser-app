<?php

use App\Http\Controllers\authcontroller;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

route::get('/login', [Authcontroller::class, 'index'])->name('login');
route::post('/login', [Authcontroller::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create']);
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/edit/{category}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/products', function () {
        return view('product.index');
    })->name('products.index');

    Route::get('/products/create', function () {
        return view('product.create');
    })->name('product.create');;

    Route::get('/products/edit', function () {
        return view('product.edit');
    })->name('product.edit');;

    Route::get('/users', function () {
        return view('user.index');
    })->name('users.index');

    Route::get('/users/create', function () {
        return view('user.create');
    });

    Route::get('/users/edit', function () {
        return view('user.edit');
    });

});
