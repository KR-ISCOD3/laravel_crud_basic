<?php

use App\Http\Controllers\CrudController;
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

// Route::get('/', function () {
//     return view('crud');
// });?


Route::get('/',[CrudController::class,'index'])->name("index");

Route::get('/{id}',[CrudController::class,'findUser'])->name('find');

Route::post('/',[CrudController::class,'store'])->name('store');
Route::put('/{id}',[CrudController::class,'update'])->name('update');
Route::delete('/{id}',[CrudController::class,'destroy'])->name('destroy');
