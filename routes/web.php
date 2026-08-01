<?php

use App\Http\Controllers\LgaController;
use App\Http\Controllers\PollingUnitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Question 1
|--------------------------------------------------------------------------
| Display result for a single polling unit
*/
Route::get('/polling-units', [PollingUnitController::class, 'index'])
    ->name('polling-units.index');


/*
|--------------------------------------------------------------------------
| Question 2
|--------------------------------------------------------------------------
| Sum results for all polling units under an LGA
*/
Route::get('/lga-results', [LgaController::class, 'index'])
    ->name('lga-results.index');


/*
|--------------------------------------------------------------------------
| Question 3
|--------------------------------------------------------------------------
| Add a new polling unit result
*/
Route::get('/polling-units/create', [PollingUnitController::class, 'create'])
    ->name('polling-units.create');

Route::post('/polling-units', [PollingUnitController::class, 'store'])
    ->name('polling-units.store');


Route::get('/polling-units/{id}', [PollingUnitController::class, 'show'])
    ->name('polling-units.show');


/*--------------------------------------------------------------------------
|--------------------------------------------------------------------------
| Get wards for a specific LGA
*/
Route::get('/lgas/{lga}/wards', [PollingUnitController::class, 'getWards'])
    ->name('lgas.wards');
