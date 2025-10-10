<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
        return view('welcome');
    });

Route::middleware(['auth', 'role:1'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('register', [AuthController::class, 'registercreate'])->name('register');
Route::post('register1', [AuthController::class, 'registerstore'])->name('register.store');
Route::get('new', [UserController::class, 'view'])->name('new');
Route::get('department', [DepartmentController::class, 'index'])->name('create');
// web.php


Route::post('store', [DepartmentController::class, 'store'])->name('store');
Route::get('view', [DepartmentController::class, 'show'])->name('department.view');
Route::get('edit/{id}', [DepartmentController::class, 'edit'])->name('department.edit');
Route::post('update/{id}', [DepartmentController::class, 'update'])->name('department.update');
Route::get('delete/{id}', [DepartmentController::class, 'Destroy'])->name('department.delete');



Route::get('leave', [LeaveController::class, 'index'])->name('leave.index');
Route::get('leave', [LeaveController::class, 'create'])->name('leave.create');
Route::post('leave/store', [LeaveController::class, 'store'])->name('leave.store');
Route::get('leave.view', [LeaveController::class, 'show'])->name('leave.view');
Route::get('leave.edit/{id}', [LeaveController::class, 'edit'])->name('leave.edit');
Route::post('leave.update/{id}', [LeaveController::class, 'update'])->name('leave.update');

Route::get('leave.delete/{id}', [LeaveController::class, 'Destroy'])->name('leave.delete');


Route::get('employee', [EmployeeController::class, 'create'])->name('employee.create');
Route::post('employee', [EmployeeController::class, 'store'])->name('employee.store');