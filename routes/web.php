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

Route::get('/home','HomeController@index');

Route::get('/register', 'RegisterController@index');

Route::get('/login', 'LoginController@index');

Route::post('/loginForm', 'LoginController@login');

Route::post('/store', [
    'as' => 'contact_store', 'uses' => 'HomeController@store']
);

Route::post('/registerForm', 'RegisterController@register');

Route::post('/checkEmail', 'RegisterController@checkemail');



Route::get('/getSerial', 'PanelController@serial');

Route::get('/logout', 'PanelController@logout');


