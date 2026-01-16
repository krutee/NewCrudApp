<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::apiResource('items', ItemController::class);
Route::get('/test', function() {
    return ['message' => 'API is working'];
});
