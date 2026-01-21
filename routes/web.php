<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::controller(PortfolioController::class)->group(function () {

    Route::get('/', 'home')->name('portfolio.home');
    Route::get('/projects', 'projects')->name('portfolio.projects');
    Route::get('/contact', 'contact')->name('portfolio.contact');

});
