<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DiskonController;

Route::post('/hitung-diskon', [DiskonController::class, 'hitung']);
