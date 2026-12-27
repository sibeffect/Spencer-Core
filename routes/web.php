<?php

use Illuminate\Support\Facades\Route;
use Sibeffect\SpencerCore\Http\Controllers\ContactController;

Route::post('spencer-core/contact', ContactController::class)
    ->middleware(['web', 'throttle:5,1'])
    ->name('spencer-core.contact');
