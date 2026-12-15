<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Siap diisi rute [SEMENTARA / MOCK] pada Task 1.2
Route::get('/', fn() => Inertia::render('Welcome'))->name('welcome');

Route::get('/login', fn() => Inertia::render('Auth/Login'))->name('login');

Route::get('/register', fn() => Inertia::render('Auth/Register'))->name('register');
