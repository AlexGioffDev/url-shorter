<?php

use App\Http\Controllers\UrlShorter;
use App\Models\Url;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $urls = Url::all();

    return View('welcome', [
        'urls' => $urls
    ]);
});

Route::controller(UrlShorter::class)->group(function () {
    Route::get('/{code}', 'redirect');
    Route::post('/create', 'create');
});
