<?php

use App\Http\Controllers\formController;
use Illuminate\Support\Facades\Route;
// use Phiki\Phast\Root;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bootstrap', function ( ) {
    return view('bootstrap');
});

Route::get('/bulma', function(){
    return view('bulma');
});

Route::get('/materialize', function(){
    return view('materialize');
});

Route::post('form-bulma', [FormController::class, 'store'])->name('form_bulma.submit');