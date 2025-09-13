<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/scoped/suppliers/{supplier}/portfolio/{portfolio}',[PortfolioController::class, 'destroy'])->name('portfolio.destroy')->scopeBindings();
Route::get('/suppliers/{supplier}/portfolio/{portfolio}',[PortfolioController::class, 'destroy'])->name('portfolio.destroy');