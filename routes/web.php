<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;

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

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/about', [MenuController::class, 'about'])->name('about');
Route::get('/user-list', [MenuController::class, 'userList'])->name('user-list');
Route::get('/user/{id}', [MenuController::class, 'userDetail'])->name('user-detail');
Route::get('/add-user-form', [MenuController::class, 'addUser'])->name('add-user-form');
Route::post('/add/user', [UserController::class, 'store'])->name('user.store');
Route::get('/edit/user/form/{id}', [MenuController::class, 'editUser'])->name('edit-user-form');
Route::put('/edit/user/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::get('/delete/user/{id}', [UserController::class, 'delete'])->name('delete.user');
