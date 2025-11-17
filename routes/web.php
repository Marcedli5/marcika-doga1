<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZeneController;

Route::get("/", [ZeneController::class, 'index'])->name('zene.index');
Route::get("/albums/{category}/{year?}", [ZeneController::class, 'genre'])->name('zene.genre');
Route::get("/album/{id}", [ZeneController::class, 'show'])->name('zene.show');
