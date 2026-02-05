<?php

use App\Http\Controllers\MonsterController;
use Illuminate\Support\Facades\Route;

Route::get('/monsters', [MonsterController::class, 'index']);