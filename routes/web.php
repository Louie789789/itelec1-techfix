<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\RepairRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/catalog', [PageController::class, 'catalog'])->name('catalog.index');
Route::get('/contact', [PageController::class, 'contactCreate'])->name('contact.create');
Route::post('/contact', [PageController::class, 'contactStore'])->name('contact.store');

Route::get('/request', [RepairRequestController::class, 'create'])->name('request.create');
Route::post('/request', [RepairRequestController::class, 'store'])->name('request.store');

Route::get('/status', function (Request $request) {
    if ($request->filled('ticket_id')) {
        return redirect()->route('request.status', ['id' => $request->input('ticket_id')]);
    }
    return view('request.track');
})->name('request.track');

Route::get('/status/{id}', [RepairRequestController::class, 'show'])->name('request.status');
