<?php

use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\TicketItemController;
use App\Http\Controllers\Admin\TicketManageController;
use App\Http\Controllers\Admin\TicketStatusController;
use App\Http\Controllers\Api\CatalogApiController;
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

// ---------- Admin (M5 + M6) ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.catalog.index'))->name('dashboard');

    // Catalog CRUD (delete: confirmation page, then a real DELETE form)
    Route::get('catalog/{product}/delete', [CatalogController::class, 'confirmDelete'])
        ->name('catalog.confirm-delete');
    Route::resource('catalog', CatalogController::class)
        ->except(['show'])
        ->parameters(['catalog' => 'product']);

    // Repair tickets: queue + search/filter, quick status update
    Route::get('tickets', [TicketStatusController::class, 'index'])->name('tickets.index');
    Route::patch('tickets/{ticket}/status', [TicketStatusController::class, 'update'])->name('tickets.status');

    // Repair tickets: diagnosis edit, delete with confirmation
    Route::get('tickets/{ticket}/edit', [TicketManageController::class, 'edit'])->name('tickets.edit');
    Route::put('tickets/{ticket}', [TicketManageController::class, 'update'])->name('tickets.update');
    Route::get('tickets/{ticket}/delete', [TicketManageController::class, 'confirmDelete'])->name('tickets.confirm-delete');
    Route::delete('tickets/{ticket}', [TicketManageController::class, 'destroy'])->name('tickets.destroy');

    // Parts & service line items
    Route::post('tickets/{ticket}/items', [TicketItemController::class, 'store'])->name('tickets.items.store');
    Route::delete('tickets/{ticket}/items/{item}', [TicketItemController::class, 'destroy'])->name('tickets.items.destroy');
});

// JSON web service
Route::get('/api/catalog', [CatalogApiController::class, 'index'])->name('api.catalog');
