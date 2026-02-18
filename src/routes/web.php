<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminStaffController;
use App\http\Controllers\AdminRequestController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;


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


Route::get('/admin/login',function() {
    return view('admin.login');
  })->name('admin.login');

Route::middleware('auth')->get('/verify', function () {
  return view('auth.verify');
})->name('verify');


Route::middleware('auth','verified')->group(function () {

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

  Route::get('/stamp_correction_request/list',[RequestController::class,'index'])->name('requests.index');



  Route::get('/admin/attendance/list',[AdminAttendanceController::class,'index'])->name('admin.index');

  Route::get('/admin/attendance/{id}',[AdminAttendanceController::class,'show'])->name('admin.show');

  Route::patch('/admin/attendance/{id}',[AdminAttendanceController::class,'update'])->name('admin.update');

  Route::get('/admin/staff/list',[AdminStaffController::class,'index'])->name('staff.index');

  Route::get('/admin/attendance/staff/{id}',[AdminStaffController::class, 'show'])->name('staff.show');

  Route::get('/admin/attendance/{user_id}/csv', [AdminStaffController::class,'exportCsv'])->name('attendance.csv');

  Route::get('/stamp_correction_request/list',[AdminRequestController::class,'index'])->name('admin.requests');

  Route::get('/stamp_correction_request/approve/{attendance_correct_request_id}',[AdminRequestController::class,'show'])->name('requests.show');

  Route::patch('/stamp_correction_request/approve/{attendance_correct_request_id}',[AdminRequestController::class,'approve'])->name('requests.approve');

});
