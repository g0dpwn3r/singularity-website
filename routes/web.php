<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','HomeController@index');

Route::post('/contact', 'ContactController@contact');

// File upload and compression routes
Route::post('/upload', 'FileController@upload');
Route::post('/compress', 'FileController@compress');
Route::get('/download/{filename}', 'FileController@download')->name('file.download');
Route::post('/payment/success', 'FileController@paymentSuccess');
