<?php

use App\Http\Controllers\EvalDeskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EvalDeskController::class, 'index'])->name('home');
Route::post('/evaluate', [EvalDeskController::class, 'evaluate'])->name('evaluate');
