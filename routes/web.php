<?php

use App\Http\Controllers\MatkulController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/matkul', [MatkulController::class, 'index'])->name('matkul.index');
Route::post('/matkul', [MatkulController::class,'store'])->name('matkul.store');
Route::get('/matkul/{id}/edit', [MatkulController::class, 'edit'])->name('matkul.edit');
Route::put('/matkul/{id}', [MatkulController::class,'update'])->name('matkul.update');
Route::delete('/matkul/{id}', [MatkulController::class, 'delete'])->name('matkul.delete');