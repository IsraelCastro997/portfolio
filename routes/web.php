<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [App\Http\Controllers\PortafolioController::class, 'index'])->name('index');

Auth::routes();

Route::resource('/proyectos', App\Http\Controllers\ProyectoController::class);

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('lang/{lang}', [LanguageController::class, 'swap'])->name('lang.swap');
Route::get('/gallery', [HomeController::class, 'getGallery'])->name('gallery');
Route::get('/carousel', [HomeController::class, 'getcarousel'])->name('carousel');
Route::get('/animation', [HomeController::class, 'getAnimation']);
