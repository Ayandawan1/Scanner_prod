<?php

use Illuminate\Support\Facades\Route;

Route::get('/guard', function () {
    return view('guard');
});

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
