<?php

use App\Http\Controllers\BeldumControl;
use Illuminate\Support\Facades\Route;

Route::get('beldum', [BeldumControl::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello', function() {
    return 'Halloooooo azka here';
});
