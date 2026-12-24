<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactConttroller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', [ViewController::class, 'welcome']);
Route::get('/home', [HomeController::class, 'home']);
Route::get('/about', [AboutController::class, 'about']);
Route::get('/contact', [ContactConttroller::class,'contact']);
