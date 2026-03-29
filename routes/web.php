<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\WordController;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\AnimationController; 

#animation
// Route::get('/ani', [AnimationController::class, 'index']);

# home
Route::get('/',[HomeController::class, 'index'] );

# pakage
# 1. get
Route::get('/packages', [PackageController::class, 'package'])->name('packages.package');
Route::get('/packages/{level}', [PackageController::class, 'index'])->name('packages.index');

# words
# 1. get/show/create
Route::get('/words', [WordController::class, 'index'])->name('words.index');
Route::get('/words/create', [WordController::class, 'create'])->name('words.create');
Route::post('/words', [WordController::class, 'store'])->name('words.store');
Route::get('/words/{id}', [WordController::class, 'show'])->name('words.show');

# 2. edit/update
Route::get('/words/{id}/edit', [WordController::class, 'edit'])->name('words.edit');
Route::put('/words/{id}', [WordController::class, 'update'])->name('words.update');

# 3. destroy
Route::delete('words/{id}/', [WordController::class, 'destroy'])->name('words.destroy');




