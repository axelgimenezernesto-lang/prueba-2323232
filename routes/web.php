<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('escaner',function () {
    return view('dni-escaner');
});

