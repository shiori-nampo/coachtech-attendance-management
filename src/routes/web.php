<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::middleware('auth')->group(function () {

  Route::post('/logout',function () {
    Auth::logout();
    return redirect('/login');
  })->name('logout');

  Route::get('/attendance',[AttendanceController::class,'create'])->name('attendance.create');

  Route::post('/attendance',[AttendanceController::class,'store'])
  ->name('attendance.store');

  Route::get('/attendance/list',[AttendanceController::class,'index'])->name('attendance.index');

  Route::get('/attendance/detail/{id}',[AttendanceController::class,'show'])->name('attendance.show');

  Route::patch('/attendance/detail/{id}',[AttendanceController::class,'update'])->name('attendance.update');

  Route::post('/attendance/detail/{id}',[AttendanceController::class,'update']);

});
