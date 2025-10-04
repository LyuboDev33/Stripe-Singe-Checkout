<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StripePayments;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/buy', [StripePayments::class, 'buy'])->name('buy');

Route::get('/success', [StripePayments::class, 'success'])->name('success');
Route::get('/fail', [StripePayments::class, 'fail'])->name('fail');
