<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth')->group(function () {
        Route::get('/anexo/', 'IndexController@index');
        Route::get('/anexo/{anexo}', 'IndexController@show');
        Route::post('/anexo', 'IndexController@store');
        Route::delete('/anexo/{anexo}', 'IndexController@destroy');
    });
});
