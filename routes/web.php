<?php

use Illuminate\Support\Facades\Route;

// Контроллеры 

use App\Http\Controllers\MediaController;

// РОУТЫ ЭТОГО ФАЙЛА ДОЛЖНЫ ТОЛЬКО НАПРАВЛЯТЬ ЗАПРОСЫ

Route::get('/', function () {
    return view('app');
});

Route::get('/test', function() {
    return response()->json(['status' => 'API работает!']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::post('/media', [MediaController::class, 'store']);
Route::patch('/media/{mediaItem}', [MediaController::class, 'update']);
Route::delete('/media/{media}', [MediaController::class, 'destroy']);