<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;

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

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/program/perhotelan', function () {

    return view('program.perhotelan');

})->name('program.perhotelan');

Route::get('/program/kuliner', function () {

    return view('program.kuliner');

})->name('program.kuliner');

Route::get('/alumni', function () {

    return view('alumnis.alumni');

})->name('alumni');

/*
|--------------------------------------------------------------------------
| TENTANG SEKOLAH
|--------------------------------------------------------------------------
*/

Route::get('/tentang/profil', [AboutController::class, 'profil'])
    ->name('tentang.profil');


Route::get('/tentang/sejarah', [AboutController::class, 'sejarah'])
    ->name('tentang.sejarah');


Route::get('/tentang/visi-misi', [AboutController::class, 'visiMisi'])
    ->name('tentang.visi-misi');

// Route::get('/', function () {
//     return view('welcome');
// });
