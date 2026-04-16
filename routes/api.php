<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WANotifyController;

Route::post('/wa-notify', [WANotifyController::class, 'store']);
