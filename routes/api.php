<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriverSearchController;

Route::post('/find-drivers', [DriverSearchController::class, 'findNearest']);