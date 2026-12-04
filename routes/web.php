<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('index'); 


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('admin-test')->middleware('role:admin')->name('admin-test');
    Route::get('manager-test')->middleware('role:admin,manager')->name('manager-test');
    Route::get('employee-test')->middleware('role:admin,manager,employee')->name('employee-test');

});

require __DIR__.'/auth.php';
