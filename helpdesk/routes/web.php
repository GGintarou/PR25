<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});

Route::prefix('tickets')->name('tickets.')->group(function () {
    Route::get('/', [TicketController::class, 'index'])->name('index');
    Route::get('/create', [TicketController::class, 'create'])->name('create');
    Route::post('/', [TicketController::class, 'store'])->name('store');
    Route::get('/{id}', [TicketController::class, 'show'])->whereNumber('id')->name('show');
    Route::delete('/{id}', [TicketController::class, 'destroy'])->whereNumber('id')->name('destroy');
});

Route::get('/tickets-data', [TicketController::class, 'data'])->name('tickets.data');
Route::get('/about', AboutController::class)->name('about');
