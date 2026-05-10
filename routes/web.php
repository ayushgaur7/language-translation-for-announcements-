<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\AuthController;

Route::get('/', fn() => redirect()->route('display.board'));

Route::get('/display', [DisplayController::class, 'index'])->name('display.board');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/',           [AdminController::class, 'index'])->name('admin.index');
    Route::get('/create',     [AdminController::class, 'create'])->name('admin.create');
    Route::post('/store',     [AdminController::class, 'store'])->name('admin.store');

    Route::put('/announcements/{announcement}/toggle',  [AdminController::class, 'toggleStatus'])->name('admin.announcements.toggle');
    Route::delete('/announcements/{announcement}',      [AdminController::class, 'destroy'])->name('admin.announcements.destroy');

    Route::get('/languages',                            [LanguageController::class, 'index'])->name('admin.languages.index');
    Route::put('/languages/{language}/toggle',          [LanguageController::class, 'toggleStatus'])->name('admin.languages.toggle');
});
