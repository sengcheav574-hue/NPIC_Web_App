<?php

use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', [ViewController::class, 'welcome']);
Route::get('/home', [ViewController::class, 'home']);
