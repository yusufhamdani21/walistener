<?php

use App\Http\Controllers\WANotifyController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [WANotifyController::class, 'index']);