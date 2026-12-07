<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/catalog', [PageController::class, 'catalog'])->name('catalog.index');
Route::get('/contact', [PageController::class, 'contactCreate'])->name('contact.create');
Route::post('/contact', [PageController::class, 'contactStore'])->name('contact.store');