<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperheroController;

Route::get('/', [SuperheroController::class, 'index']);
Route::resource('superheroes', SuperheroController::class);
