<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WordController;
use App\Http\Controllers\HomeController; 

# home
Route::get('/',[HomeController::class, 'index'] );

# get/show/create
Route::get('/words', [WordController::class, 'index'])->name('words.index');
Route::get('/words/create', [WordController::class, 'create'])->name('words.create');
Route::post('/words', [WordController::class, 'store'])->name('words.store');
Route::get('/words/{id}', [WordController::class, 'show'])->name('words.show');

# edit/update
Route::get('/words/{id}/edit', [WordController::class, 'edit'])->name('words.edit');
Route::put('/words/{id}', [WordController::class, 'update'])->name('words.update');

# destroy
Route::delete('words/{id}/', [WordController::class, 'destroy'])->name('words.destroy');




