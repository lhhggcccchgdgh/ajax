<?php

use Illuminate\Support\Facades\Route;

Route::get('activate', [\App\Lib\WiseController::class, 'activation'])->name('activation');
Route::post('activate', [\App\Lib\WiseController::class, 'activationSubmit'])->name('activationSubmit');
