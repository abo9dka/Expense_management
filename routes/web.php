<?php

use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [ExpenseController::class, 'index']);
Route::get('/create', [ExpenseController::class, 'create']);
Route::post('/store', [ExpenseController::class, 'store']);
Route::delete('/delete/{id}', [ExpenseController::class, 'destroy']);
Route::get('/edit/{id}', [ExpenseController::class, 'edit']);
Route::put('/update/{id}', [ExpenseController::class, 'update']);
Route::get('/filter/{type}', [ExpenseController::class, 'filter']);
