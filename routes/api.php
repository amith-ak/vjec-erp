<?php

use App\Http\Controllers\Admin\EmployeeTypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/employeetypes', [EmployeeTypeController::class, 'apiIndex']);
Route::patch('/employeetypes/{id}/status', [EmployeeTypeController::class, 'updateStatus']);
