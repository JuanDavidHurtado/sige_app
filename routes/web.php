<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CLogin;
use App\Http\Controllers\CHome;
use App\Http\Controllers\CDocente;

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

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [CLogin::class, 'index'])->name('login');
Route::post('/login', [CLogin::class, 'login'])->name('login.post');
Route::post('/logout', [CLogin::class, 'logout'])->name('logout');

Route::middleware('auth.session.custom')->group(function () {
    Route::get('/home', [CHome::class, 'index'])->name('home');
    Route::get('/docentes', [CDocente::class, 'index'])->name('docentes');
});
