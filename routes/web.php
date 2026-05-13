<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FruitController;
use App\Http\Controllers\ReportController;



Route::get('/', function () {return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware(['auth'])->group(function () {

   
    Route::get('/profile',[ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('fruits',FruitController::class);

    Route::get('/reports',[ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf',[ReportController::class, 'exportPDF'])->name('reports.pdf');
    Route::get('/reports/excel',[ReportController::class, 'exportExcel'])->name('reports.excel');
});

require __DIR__.'/auth.php';