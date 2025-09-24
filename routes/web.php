<?php

use App\Http\Controllers\UserController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/login',[UserController::class,'login'])->name('login');
Route::get('/signup',[UserController::class,'signup'])->name('register');
Route::post('login',[UserController::class,'logincheck'])->name('logincheck');
Route::post('signup',[UserController::class,'registercheck'])->name('registercheck');
Route::get('/dashboard',[UserController::class,'godashboard'])->name('godashboard');
Route::get('/admin/dashboard', [UserController::class, 'index'])->name('admin.dashboard');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
Route::delete('/users', [UserController::class, 'destroyAll'])->name('users.destroyAll');
