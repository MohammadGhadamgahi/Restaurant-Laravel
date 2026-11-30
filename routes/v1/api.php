<?php

use App\Http\Controllers\PackageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\RestController;
use App\Http\Controllers\KarbarsController;
use App\Http\Controllers\OrdersController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/packages', [PackageController::class, 'index']);
Route::get('/Airports', [AirportController::class, 'get']);
Route::post('/Airports', [AirportController::class, 'store']);

//Restaurent Foodlist
Route::get('/rest/{id}', [RestController::class, 'show']);
Route::post('/rest', [RestController::class, 'store']);
Route::put('/rest/{id}', [RestController::class, 'update']);
Route::delete('/rest/{id}', [RestController::class, 'destroy']);
//Restaurent KarbarsList
Route::get('/karbars',[KarbarsController::class, 'show']);
Route::post('/karbars',[KarbarsController::class, 'store']);
Route::put('/karbars/{id}',[KarbarsController::class, 'update']);
Route::delete('/karbars/{id}',[KarbarsController::class, 'destroy']);
//Restaurent OrdersList
Route::get('/orders/{id}',[OrdersController::class, 'show']);
Route::post('/orders',[OrdersController::class, 'store']);
Route::put('/orders/{id}',[OrdersController::class, 'update']);
Route::delete('/orders/{id}',[OrdersController::class, 'destroy']);


