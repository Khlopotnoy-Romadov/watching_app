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
        ['id' => 1, 'title' => 'Мстители', 'type' => 'movie', 'rating' => '1', 'status' => 'planned'],
        ['id' => 2, 'title' => 'Ходячие мертвецы', 'type' => 'series', 'rating' => '5', 'status' => 'watching'],
        ['id' => 3, 'title' => 'Наруто', 'type' => 'anime', 'rating' => '10', 'status' => 'completed']
    ]);
});