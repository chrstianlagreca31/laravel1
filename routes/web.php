<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});
Route::get('/chisiamo', function () {
    return view('chisiamo');
});
Route::get('/pagina2', function () {
    return view('pagina2');
});