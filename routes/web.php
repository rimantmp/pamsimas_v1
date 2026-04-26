<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintReceiptController;

Route::get('/', \App\Livewire\PublicPortal::class);

Route::get('/receipt/{invoice}/print', PrintReceiptController::class)->name('receipt.print')->middleware('auth');
