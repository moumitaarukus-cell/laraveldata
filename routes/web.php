<?php

use Illuminate\Support\Facades\Route;

Route::get('/register', function () {
    return view('register');
});
Route::view('/', 'login')->name('login');

Route::get('/dashboard',function(){
    return view('home');
});
