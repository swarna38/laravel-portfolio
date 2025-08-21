<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/about', [AboutController::class,'index'])->name('about');
Route::get('/resume', [ResumeController::class,'index'])->name('resume');
Route::get('/portfolio', [PortfolioController::class,'index'])->name('portfolio');
Route::get('/contact', [ContactController::class,'index'])->name('contact');



