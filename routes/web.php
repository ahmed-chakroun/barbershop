<?php

use App\Http\Controllers\HaircutController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HaircutController::class ,'index']);
