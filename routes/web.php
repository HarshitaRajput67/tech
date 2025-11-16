<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\ContactController;
Route::get('/home', [ContactController::class, 'index'])
     ->name('home');
     Route::get('/projects', [ContactController::class, 'show'])->name('projects.show');

Route::get('/experience', [ContactController::class, 'experience'])->name('experience');
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');
Route::post('/send-quote', [ContactController::class, 'sendQuote'])->name('send.quote');
