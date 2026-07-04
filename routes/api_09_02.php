<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

/*Route::middleware('auth:api')->get('/user', function (Request $request) {
return $request->user();
});*/

Route::post('login', 'AccountController@login');
Route::post('signup', 'AccountController@register');
Route::post('social-login', 'AccountController@socialLogin');
Route::post('reset-password', 'AccountController@resetPassword');

 
Route::group(['middleware' => 'jwt.auth'], function () {
    
    Route::post('logout', 'AccountController@logout');
    Route::post('change-password', 'AccountController@changePassword');
    Route::get('get-user-detail', 'AccountController@getAuthUser');
 
});

Route::prefix('v1')->group(function () {
    Route::post('login', 'Api\AuthController@login');
    Route::post('register', 'Api\AuthController@register');
    Route::post('social_login', 'Api\AuthController@socialLogin');
    Route::get('country_list','Api\AuthController@country_list');
    Route::group(['middleware' => 'auth:api'], function () {
        Route::get('getUser', 'Api\AuthController@getUser');
        Route::post('profile-update', 'Api\AuthController@profile_update');
        Route::post('logout', 'Api\AuthController@logout');
        Route::get('services_list','Api\AuthController@services_list');
    });
});
