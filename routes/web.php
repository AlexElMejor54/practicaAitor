<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegaloController;

Route::resource('regalos', RegaloController::class)->middleware('precio');

Route::get('/', function () {
	return redirect()->route('regalos.index');
});

