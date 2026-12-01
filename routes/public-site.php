<?php

use App\Http\Controllers\PublicSite\PublicSitePageController;
use App\Http\Middleware\ForcePublicEnglish;
use Illuminate\Support\Facades\Route;

Route::middleware(ForcePublicEnglish::class)
    ->controller(PublicSitePageController::class)
    ->group(function () {
        Route::get('/', 'home')->name('publicSite.home');
        Route::redirect('/home', '/');
        Route::post('/contact', 'contactSubmit')->name('publicSite.contact.submit');
    });
