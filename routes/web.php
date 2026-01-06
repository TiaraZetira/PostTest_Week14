<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $items = Schema::hasTable('items') ? Item::all() : collect();
    $loans = Schema::hasTable('loans') ? Loan::with('item')->get() : collect();
    
    return view('welcome', compact('items', 'loans'));

    
});

Route::get('/', function () {
    $items = App\Models\Item::all();
    // Mengambil pinjaman yang belum dikembalikan
    $loans = App\Models\Loan::with('item')->whereNull('return_date')->get();
    
    return view('welcome', compact('items', 'loans'));
});

Route::post('/borrow', [LoanController::class, 'store'])->name('loan.store');
Route::post('/return/{id}', [LoanController::class, 'returnItem'])->name('loan.return');