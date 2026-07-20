<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Managers\ManagersController;
use App\Http\Controllers\Teachers\TeachersController;
use App\Http\Controllers\Students\StudentsController;


Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:admin'])->prefix('admin')->as('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name( 'dashboard');
        Route::post('/users/store', [AdminController::class, 'storeUser'])->name('users.store');
        Route::post('/users/{id}/delete', [AdminController::class, 'destroyUser'])->name('users.delete');

        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}/update', [AdminController::class, 'updateUser'])->name('users.update');
         });
    });
   Route::middleware(['role:manager'])->prefix('manager')->as('manager.')->group(function () {
       Route::get('/dashboard', [ManagersController::class, 'index'])->name('dashboard');
       Route::post('/users/store', [ManagersController::class, 'storeUser'])->name('users.store');

       Route::post('/users/{id}/delete', [ManagersController::class, 'destroyUser'])->name('users.delete');
       Route::get('/users/{id}/edit', [ManagersController::class, 'editUser'])->name('users.edit');
       Route::put('/users/{id}/update', [ManagersController::class, 'updateUser'])->name('users.update');

   });
   route::middleware(['role:teacher'])->prefix('teacher')->as('teacher.')->group(function () {
       Route::get('/dashboard', [TeachersController::class, 'index'])->name('dashboard');
       Route::post('/students/store', [TeachersController::class, 'storeStudent'])->name('students.store');
   });
   Route::middleware(['role:student'])->prefix('student')->as('student.')->group(function () {
       Route::get('/dashboard', function() {return view('student.dashboard.index');})->name('dashboard');
   });
