<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeController;

// Route::get('/coffeehomepage', function () {
//     return view('index');
// });

Route::get('/coffeewebpage', [CoffeeController::class, 'index'])->name('coffee.index');

// Route::post('/', [CoffeeController::class, 'store'])->name('create');
Route::post('/store', [CoffeeController::class, 'store'])->name('CoffeeShop.store');

// Update
Route::put('/{id}', [CoffeeController::class, 'update'])->name('update');

Route::delete('/{id}', [CoffeeController::class, 'destroy'])->name('delete');
