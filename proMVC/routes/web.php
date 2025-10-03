<?php

use App\Http\Controllers\PersonalController;

Route::get('/', function () {
    return redirect('/personal');
});

/*/ Rutas visibles para consultantes
Route::middleware(['rol:consultante'])->group(function () {
    Route::get('personal', [PersonalController::class, 'index'])->name('personal.index');
    Route::get('personal/{id}', [PersonalController::class, 'show'])->name('personal.show');
});
*/

// Rutas para gestión del personal (sin login)
Route::get('/personal', [PersonalController::class, 'index'])->name('personal.index');
Route::get('/personal/create', [PersonalController::class, 'create'])->name('personal.create');
Route::post('/personal', [PersonalController::class, 'store'])->name('personal.store');
Route::get('/personal/{id}/edit', [PersonalController::class, 'edit'])->name('personal.edit');
Route::put('/personal/{id}', [PersonalController::class, 'update'])->name('personal.update');
Route::delete('/personal/{id}', [PersonalController::class, 'destroy'])->name('personal.destroy');









/*
use Illuminate\Support\Facades\Route;


|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|


Route::get('/', function () {
    return view('welcome');
});
*/
