<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('layouts.app');
});

// Server-rendered item detail page (so /items/{uuid} shows a clean detail view)
Route::get('/items/{item}', [ItemController::class, 'webShow'])->name('items.show');
// Web delete route for graceful redirects from the detail page
Route::delete('/items/{item}', [ItemController::class, 'webDestroy'])->name('items.web.destroy');
// Web edit page and update handler
Route::get('/items/{item}/edit', [ItemController::class, 'webEdit'])->name('items.edit');
Route::put('/items/{item}', [ItemController::class, 'webUpdate'])->name('items.update');

// Serve the SPA for any other web route — the frontend will call the API (/api/items)
Route::get('/{any}', function () {
    return view('layouts.app');
})->where('any', '.*');