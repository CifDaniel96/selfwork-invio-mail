<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage']) -> name('home');
Route::get('/reserve', [PublicController::class, 'reserve']) -> name('prenota');
Route::get('/thank-you',[PublicController::class, 'thankYou'])->name('thank.you');

Route::post('/reserve/contactus',[PublicController::class, 'contactUs']) -> name('contact');

