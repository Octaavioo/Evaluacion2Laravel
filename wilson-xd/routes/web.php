<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);



Route::get('/desktop', function () {
    return view('desktop');
})->middleware('auth');



Route::get('/lares-downloads', [SongController::class, 'index'])
    ->middleware('auth');

Route::post('/download/{id}', [SongController::class, 'download'])
    ->middleware('auth');



Route::get('/musica', [SongController::class, 'library'])
    ->middleware('auth');

Route::post('/musica/remove/{id}', [SongController::class, 'remove'])
    ->middleware('auth');



Route::get('/panel', [PanelController::class, 'index'])
    ->middleware('auth');

Route::post('/panel/update', [PanelController::class, 'update'])
    ->middleware('auth');



Route::get('/blue-screen', function () {
    return view('blue-screen');
})->middleware('auth');