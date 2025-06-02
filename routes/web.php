<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/test', function() {
    return response()->json(['status' => 'API работает!']);
});

Route::get('/media', function () {
    return response()->json([
        ['id' => 1, 'title' => 'Мстители', 'type' => 'movie'],
        ['id' => 2, 'title' => 'Ходячие мертвецы', 'type' => 'series'],
        ['id' => 3, 'title' => 'Наруто', 'type' => 'anime']
    ]);
});