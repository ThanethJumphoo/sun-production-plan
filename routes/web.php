<?php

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

use App\Http\Controllers\AuthController;

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    Route::get('/master-data/yields', [App\Http\Controllers\MasterData\YieldController::class, 'index'])->name('master-data.yields');
    Route::post('/master-data/yields/part', [App\Http\Controllers\MasterData\YieldController::class, 'storePart']);
    Route::put('/master-data/yields/part/{id}', [App\Http\Controllers\MasterData\YieldController::class, 'updatePart']);
    Route::delete('/master-data/yields/part/{id}', [App\Http\Controllers\MasterData\YieldController::class, 'deletePart']);

    Route::post('/master-data/yields/process', [App\Http\Controllers\MasterData\YieldController::class, 'storeProcess']);
    Route::delete('/master-data/yields/process/{id}', [App\Http\Controllers\MasterData\YieldController::class, 'deleteProcess']);

    Route::post('/master-data/yields/item', [App\Http\Controllers\MasterData\YieldController::class, 'storeItem']);
    Route::delete('/master-data/yields/item/{id}', [App\Http\Controllers\MasterData\YieldController::class, 'deleteItem']);
});
