<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});
Route::controller(EmployeeController::class)->group(function () {
    Route::get('/employees', 'index')->name('employees.index');
    Route::get('/export-employees', 'export')->name('export.employees');
    Route::post('/generate', 'generate')->name('employees.generate');
    Route::post('/reset', 'reset')->name('employess.reset');
});

