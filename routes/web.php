<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/employee-form', [employeeController::class, 'index'])->name('employee');

Route::post('/create-employee', [employeeController::class, 'create'])->name('created-employee');

Route::get('/employee-list', [employeeController::class, 'showData'])->name('employee-list');

Route::get("/employee-delete/{id}",[employeeController::class, 'destroy'])->name('employee.delete');