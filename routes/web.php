<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//tampilkan 
Route::get('rumus', [\App\Http\Controllers\RumusController::class, 'rumus'])->name('rumus');
Route::post('/rumus/kubus', [\App\Http\Controllers\RumusController::class, 'actionKubus'])->name('rumus.kubus');
Route::post('/rumus/balok', [\App\Http\Controllers\RumusController::class, 'actionBalok'])->name('rumus.balok');
Route::post('/rumus/limassegiempat', [\App\Http\Controllers\RumusController::class, 'actionLimasSegiempat'])->name('rumus.limassegiempat');
Route::post('/rumus/tabung', [\App\Http\Controllers\RumusController::class, 'actionTabung'])->name('rumus.tabung');
Route::post('/rumus/bola', [\App\Http\Controllers\RumusController::class, 'actionBola'])->name('rumus.bola');
