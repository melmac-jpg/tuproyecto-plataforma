<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');

/*
| Prefix Api
*/
Route::group(['prefix' => 'convocatoria', 'as' => 'convocatoria.'], function() {
	Route::resource('informe', 'Convocatoria\InformeController', ['only' => ['show']]);
});

Route::group(['prefix' => 'user', 'as' => 'user.'], function() {
	Route::resource('createuser', 'User\validateController', ['only' => ['store']]);
});

Route::resource('comunidad', 'ComunidadController', ['only' => ['index']]);
Route::resource('curso', 'CursoController', ['only' => ['index']]);
Route::resource('blog', 'BlogController', ['only' => ['index']]);
Route::resource('evento', 'EventoController', ['only' => ['index']]);
Route::resource('foro', 'ForoController', ['only' => ['index','show']]);

Route::post('register', 'User\validateController@register');
Route::post('login', 'User\validateController@authenticate');

Route::group(['middleware' => ['jwt.verify']], function() {
	Route::get('user', 'User\validateController@getAuthenticatedUser');
	Route::get('closed', 'DataController@closed');
});
