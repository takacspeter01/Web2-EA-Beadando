<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use App\Http\Controllers\AdatbazisController;
use App\Http\Controllers\UzenetController;

Route::get('/', function () {
return view('index');
})->name('home');
Route::get('/adatbazis', [AdatbazisController::class, 'index'])->name('adatbazis');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {return Inertia::render('dashboard');})->name('dashboard');
    Route::get('user', function () { return view('user'); })->name("user");
    Route::get('admin', 'App\Http\Controllers\AdminController@adminPage');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('exercise1', function () { return view('view1'); });
Route::get('introduction', function () { return view('introduction'); });

Route::get('/crud/admin', [AdatbazisController::class, 'admin'])->name('crud.admin');
Route::get('/crud/create', [AdatbazisController::class, 'create'])->name('crud.create');
Route::post('/crud', [AdatbazisController::class, 'store'])->name('crud.store');
Route::get('/crud/{gep}/edit', [AdatbazisController::class, 'edit'])->name('crud.edit');
Route::put('/crud/{gep}', [AdatbazisController::class, 'update'])->name('crud.update');
Route::delete('/crud/{gep}', [AdatbazisController::class, 'destroy'])->name('crud.destroy');

Route::get('/diagram', [AdatbazisController::class, 'diagram'])->name('diagram');

Route::get('/kapcsolat', [UzenetController::class, 'create'])->name('kapcsolat.create');
Route::post('/kapcsolat', [UzenetController::class, 'store'])->name('kapcsolat.store');

Route::middleware('auth')->group(function () {
    Route::get('/uzenetek', [UzenetController::class, 'index'])->name('uzenetek.index');
});