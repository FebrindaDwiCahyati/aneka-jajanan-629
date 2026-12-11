<?php

use App\Http\Controllers\Jajanan629Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));
Route::get('/dashboard', [Jajanan629Controller::class, 'dashboard'])->name('dashboard');
Route::resource('jajanan', Jajanan629Controller::class);