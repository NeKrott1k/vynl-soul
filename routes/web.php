<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/register', function () {
    return view('auth.register');
})->name('auth.register');

Route::get('/auth/login', function () {
    return view('auth.login');
})->name('auth.login');

// TODO: реализовать восстановление пароля (предпросмотр формы)
Route::get('/auth/forgot-password', function () {
    return view('auth.login');
})->name('password.request');
