<?php

use App\Http\Controllers\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

Route::resource('inventaris', InventarisController::class);
