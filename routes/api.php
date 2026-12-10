<?php

use App\Http\Controllers\Api\ChatController;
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

/*
|--------------------------------------------------------------------------
| TRIGRISKA AI
|--------------------------------------------------------------------------
|
| Endpoint chat untuk asisten AI sekolah.
|
| Dipanggil dari frontend public/js/trigriska.js.
| API key LLM hanya dibaca di server.
|
| Rate limit: 20 pesan/menit + batas harian per IP
| (lihat RouteServiceProvider).
|
*/

Route::post('/chat', [ChatController::class, 'chat'])
    ->middleware('throttle:trigriska')
    ->name('api.chat');
